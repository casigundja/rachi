<?php

use App\Models\{BusinessUnit, Customer, Order, Quote, Role, ServiceRequest, User};
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\{Artisan, DB, Hash};

final class SecurityAuditTest extends TestCase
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
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\BusinessUnitSeeder', '--force' => true]);
    }

    private function createUser(string $role = 'customer'): User
    {
        return User::create([
            'name' => 'Teste ' . $role,
            'email' => uniqid('sec-') . '@example.test',
            'password' => Hash::make('StrongPass2026!'),
            'role_id' => Role::where('slug', $role)->firstOrFail()->id,
            'status' => 'active',
        ]);
    }

    public function test_idor_two_accounts_cannot_access_each_others_resources_or_admin(): void
    {
        $userA = $this->createUser('customer');
        $userB = $this->createUser('customer');
        $custA = Customer::create(['user_id' => $userA->id, 'type' => 'individual', 'status' => 'active']);
        Customer::create(['user_id' => $userB->id, 'type' => 'individual', 'status' => 'active']);
        $unit = BusinessUnit::firstOrFail();

        $reqA = ServiceRequest::create([
            'protocol' => 'SOL-SEC-001',
            'customer_id' => $custA->id,
            'business_unit_id' => $unit->id,
            'title' => 'Solicitação Privada A',
            'description' => 'Dados confidenciais de A',
            'status' => 'new',
            'priority' => 'normal',
        ]);

        // User B cannot view or message User A's request, nor access admin endpoints
        $this->actingAs($userB)->getJson('/api/requests/' . $reqA->id)->assertStatus(403);
        $this->actingAs($userB)->postJson('/solicitacoes/' . $reqA->id . '/mensagem', ['message' => 'Invasão'])->assertStatus(403);
        $this->actingAs($userB)->get('/admin-dashboard')->assertStatus(403);
        $this->actingAs($userB)->postJson('/api/orders/1/paid', [])->assertStatus(403);
    }

    public function test_sqli_and_xss_inputs_are_safely_handled(): void
    {
        $user = $this->createUser('customer');

        // SQL Injection attempt on login must fail
        $this->postJson('/login', [
            'email' => "' OR '1'='1",
            'password' => "' OR '1'='1",
        ])->assertStatus(422);

        // SQL Injection attempt on complaint protocol lookup must not leak records
        $this->getJson('/reclamacoes-e-denuncia/consultar?protocolo=' . urlencode("' OR '1'='1"))
            ->assertStatus(404);

        // XSS payload on public request is escaped / safely JSON-encoded
        $xss = '<script>alert("xss")</script>';
        $res = $this->actingAs($user)->postJson('/api/tec/solicitar-proposta', [
            'name' => 'Cliente Teste',
            'email' => $user->email,
            'phone' => '+244923000111',
            'servico' => $xss,
            'detalhes' => 'Teste XSS ' . $xss,
        ]);
        $this->assertTrue(in_array($res->getStatusCode(), [200, 201, 422]));
        $this->assertStringNotContainsString('<script>alert("xss")</script>', $this->get('/')->getContent());
    }

    public function test_security_headers_and_password_policy_are_enforced(): void
    {
        $home = $this->get('/');
        $home->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $this->assertStringContainsString('no-store', (string) $home->headers->get('Cache-Control'));

        // 6-char password must be rejected (min:10 required)
        $this->postJson('/registro', [
            'name' => 'Novo Cliente',
            'email' => 'shortpw@example.test',
            'password' => '123456',
            'password_confirmation' => '123456',
        ])->assertStatus(422);
    }
}
