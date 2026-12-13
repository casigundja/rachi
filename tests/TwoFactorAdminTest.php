<?php

use App\Models\{Role, User};
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\{Artisan, DB, Hash};

final class TwoFactorAdminTest extends TestCase
{
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'session.driver' => 'array',
            'cache.default' => 'array',
        ]);
        DB::purge('sqlite');
        Artisan::call('migrate', ['--force' => true]);
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\RoleSeeder', '--force' => true]);
    }

    private function generateTotpForSecret(string $secret): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $s = preg_replace('/[^A-Z2-7]/', '', strtoupper($secret));
        $bits = 0; $value = 0; $key = '';
        for ($i = 0; $i < strlen($s); $i++) {
            $idx = strpos($alphabet, $s[$i]);
            if ($idx === false) continue;
            $value = ($value << 5) | $idx;
            $bits += 5;
            if ($bits >= 8) {
                $key .= chr(($value >> ($bits - 8)) & 255);
                $bits -= 8;
            }
        }
        $counter = (int) floor(time() / 30);
        $msg = pack('N*', 0, $counter);
        $sig = hash_hmac('sha1', $msg, $key, true);
        $pos = ord(substr($sig, -1)) & 15;
        $bin = ((ord($sig[$pos]) & 127) << 24)
             | ((ord($sig[$pos + 1]) & 255) << 16)
             | ((ord($sig[$pos + 2]) & 255) << 8)
             | (ord($sig[$pos + 3]) & 255);
        return str_pad((string) ($bin % 1000000), 6, '0', STR_PAD_LEFT);
    }

    public function test_scenario_a_separate_admins_have_independent_2fa_secrets_and_audit_logs(): void
    {
        $superRoleId = Role::where('slug', 'super_admin')->firstOrFail()->id;

        $rodrigues = User::create([
            'name' => 'Rodrigues Lussiate',
            'email' => 'r.lussiate@gmail.com',
            'password' => Hash::make('TempRodrigues2026!'),
            'role_id' => $superRoleId,
            'status' => 'active',
        ]);

        $casimiro = User::create([
            'name' => 'Casimiro Gundja',
            'email' => 'casigundja@gmail.com',
            'password' => Hash::make('TempCasimiro2026!'),
            'role_id' => $superRoleId,
            'status' => 'active',
        ]);

        // 1. Rodrigues gera QR Code / segredo A exclusivo
        $setupA = $this->actingAs($rodrigues)->postJson('/api/account/2fa/setup', [])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('email', 'r.lussiate@gmail.com');
        $secretA = $setupA->json('secret');
        $this->assertNotEmpty($secretA);
        $this->assertStringContainsString('r.lussiate%40gmail.com', $setupA->json('otpauth_uri'));

        $codeA = $this->generateTotpForSecret($secretA);
        $confirmA = $this->actingAs($rodrigues)->postJson('/api/account/2fa/confirm', ['code' => $codeA])
            ->assertOk()
            ->assertJsonPath('success', true);
        $this->assertCount(8, $confirmA->json('recovery_codes'));

        // 2. Casimiro gera QR Code / segredo B exclusivo (diferente de A)
        $setupB = $this->actingAs($casimiro)->postJson('/api/account/2fa/setup', [])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('email', 'casigundja@gmail.com');
        $secretB = $setupB->json('secret');
        $this->assertNotEmpty($secretB);
        $this->assertNotSame($secretA, $secretB);
        $this->assertStringContainsString('casigundja%40gmail.com', $setupB->json('otpauth_uri'));

        // Código de Rodrigues NÃO pode ativar o 2FA de Casimiro (exceto colisão astronômica de 1 em 1 milhão)
        $codeB = $this->generateTotpForSecret($secretB);
        if ($codeA !== $codeB) {
            $this->actingAs($casimiro)->postJson('/api/account/2fa/confirm', ['code' => $codeA])
                ->assertStatus(422);
        }

        // Código próprio de Casimiro ativa corretamente
        $confirmB = $this->actingAs($casimiro)->postJson('/api/account/2fa/confirm', ['code' => $codeB])
            ->assertOk()
            ->assertJsonPath('success', true);
        $this->assertCount(8, $confirmB->json('recovery_codes'));

        // 3. Verifica persistência individual em linhas separadas da tabela users
        $rodrigues->refresh();
        $casimiro->refresh();
        $this->assertSame($secretA, $rodrigues->two_factor_secret);
        $this->assertSame($secretB, $casimiro->two_factor_secret);
        $this->assertNotNull($rodrigues->two_factor_confirmed_at);
        $this->assertNotNull($casimiro->two_factor_confirmed_at);

        // 4. Verifica /api/session e /admin/data/audit com atribuição individual
        $this->actingAs($rodrigues)->getJson('/api/session')
            ->assertOk()
            ->assertJsonPath('user.email', 'r.lussiate@gmail.com')
            ->assertJsonPath('user.two_factor_enabled', true);

        $audit = $this->actingAs($casimiro)->getJson('/admin/data/audit')->assertOk()->json('items');
        $emails = array_column($audit, 'autor_email');
        $this->assertContains('r.lussiate@gmail.com', $emails);
        $this->assertContains('casigundja@gmail.com', $emails);

        // 5. Super Admin pode resetar 2FA de outro utilizador, mas não de si mesmo por essa rota
        $this->actingAs($casimiro)->postJson('/admin/users/' . $casimiro->id . '/reset-2fa')
            ->assertStatus(422);
        $this->actingAs($casimiro)->postJson('/admin/users/' . $rodrigues->id . '/reset-2fa')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.two_factor_enabled', false);

        $rodrigues->refresh();
        $this->assertNull($rodrigues->two_factor_secret);
        $this->assertNull($rodrigues->two_factor_confirmed_at);

        // 6. Regra de dispositivo confiável: Super Admin = instantâneo (0 dias), outros perfis = 3 dias
        $this->actingAs($casimiro)->getJson('/api/account/2fa/status')
            ->assertOk()
            ->assertJsonPath('can_trust_device', false)
            ->assertJsonPath('trust_days', 0);

        $adminRoleId = Role::where('slug', 'admin')->firstOrFail()->id;
        $normalAdmin = User::create([
            'name' => 'Gestor Admin',
            'email' => 'gestor.admin@rachi.ao',
            'password' => Hash::make('TempGestor2026!'),
            'role_id' => $adminRoleId,
            'status' => 'active',
        ]);
        $this->actingAs($normalAdmin)->getJson('/api/account/2fa/status')
            ->assertOk()
            ->assertJsonPath('can_trust_device', true)
            ->assertJsonPath('trust_days', 3);

        // 7. Revogação de dispositivos confiáveis (3 dias) regista auditoria e responde 200
        $this->actingAs($normalAdmin)->postJson('/api/account/2fa/revoke-devices')
            ->assertOk()
            ->assertJsonPath('success', true);
        $this->assertDatabaseHas('activity_logs', ['action' => '2fa_devices_revoked', 'user_id' => $normalAdmin->id]);
    }
}
