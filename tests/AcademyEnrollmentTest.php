<?php

use App\Models\{BusinessUnit, Customer, Role, ServiceRequest, ServiceRequestStatusHistory, User};
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\{Artisan, DB, Hash};

final class AcademyEnrollmentTest extends TestCase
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
        BusinessUnit::where('slug', 'academy')->update(['id' => 3]);
        Role::where('slug', 'customer')->update(['id' => 16]);
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin teste',
            'email' => 'admin-acad@example.test',
            'password' => Hash::make('test-password'),
            'role_id' => Role::where('slug', 'admin')->value('id'),
            'status' => 'active'
        ]);
    }

    private function payload(): array
    {
        return [
            'solicitanteNome' => 'Dr. Manuel dos Santos',
            'solicitanteTelefone' => '+244 923 888 777',
            'solicitanteEmail' => 'aluno@banco.test',
            'solicitanteEmpresa' => 'Banco Angolano S.A.',
            'modalidadeSelecionada' => 'Mini-curso (100.000 Kz)',
            'solicitanteMensagem' => 'Turma de 12 quadros executivos para capacitação em cibersegurança.'
        ];
    }

    public function test_academy_enrollment_saves_to_database_and_returns_protocol(): void
    {
        $response = $this->postJson('/api/academy/inscrever', $this->payload());
        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['success', 'protocol', 'request_id', 'message']);

        $protocol = $response->json('protocol');
        $this->assertStringStartsWith('ACAD-', $protocol);

        $this->assertSame(1, ServiceRequest::count());
        $this->assertSame(1, Customer::count());
        $this->assertSame(1, ServiceRequestStatusHistory::count());

        $request = ServiceRequest::first();
        $this->assertSame(3, $request->business_unit_id);
        $this->assertSame($protocol, $request->protocol);
        $this->assertStringContainsString('Dr. Manuel dos Santos', $request->description);
        $this->assertStringContainsString('Banco Angolano S.A.', $request->description);
        $this->assertStringContainsString('Mini-curso (100.000 Kz)', $request->description);

        $this->actingAs($this->admin())
            ->getJson('/admin/academy/requests')
            ->assertOk()
            ->assertJsonCount(1, 'requests');
    }

    public function test_invalid_academy_submission_fails(): void
    {
        $this->postJson('/api/academy/inscrever', [
            'solicitanteNome' => '',
            'solicitanteTelefone' => '12'
        ])->assertStatus(422);

        $this->assertSame(0, ServiceRequest::count());
    }
}
