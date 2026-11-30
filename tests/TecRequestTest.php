<?php

use App\Models\{BusinessUnit, Customer, Role, ServiceRequest, ServiceRequestStatusHistory, User};
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\{Artisan, DB, Hash};

final class TecRequestTest extends TestCase
{
    public function createApplication()
    {
        $app = require __DIR__ . '/../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'session.driver' => 'array', 'cache.default' => 'array']);
        DB::purge('sqlite');
        Artisan::call('migrate', ['--force' => true]);
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\RoleSeeder', '--force' => true]);
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\BusinessUnitSeeder', '--force' => true]);
        BusinessUnit::where('slug', 'tec')->update(['id' => 1]);
        Role::where('slug', 'customer')->update(['id' => 16]);
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin teste',
            'email' => 'admin-tec@example.test',
            'password' => Hash::make('test-password'),
            'role_id' => Role::where('slug', 'admin')->value('id'),
            'status' => 'active'
        ]);
    }

    private function payload(string $service = 'Consultoria & Transformação Digital'): array
    {
        return [
            'name' => 'Cliente TI Teste',
            'email' => 'ti@empresa.test',
            'phone' => '+244 912 345 678',
            'empresa' => 'Empresa Tecnologia Lda',
            'servico' => $service,
            'detalhes' => 'Necessidade de modernização de infraestrutura cloud e ERP corporativo.'
        ];
    }

    public function test_tec_proposal_submits_and_creates_records_with_protocol(): void
    {
        $response = $this->postJson('/api/tec/solicitar-proposta', $this->payload());
        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['success', 'protocol', 'request_id', 'message']);

        $protocol = $response->json('protocol');
        $this->assertStringStartsWith('TEC-', $protocol);

        $this->assertSame(1, ServiceRequest::count());
        $this->assertSame(1, Customer::count());
        $this->assertSame(1, ServiceRequestStatusHistory::count());

        $request = ServiceRequest::first();
        $this->assertSame(1, $request->business_unit_id);
        $this->assertSame($protocol, $request->protocol);
        $this->assertStringContainsString('Cliente TI Teste', $request->description);
        $this->assertStringContainsString('+244 912 345 678', $request->description);

        $this->actingAs($this->admin())
            ->getJson('/admin/tec/requests')
            ->assertOk()
            ->assertJsonCount(1, 'requests');
    }

    public function test_invalid_tec_submission_fails(): void
    {
        $this->postJson('/api/tec/solicitar-proposta', [
            'name' => '',
            'phone' => '123'
        ])->assertStatus(422);

        $this->assertSame(0, ServiceRequest::count());
    }
}
