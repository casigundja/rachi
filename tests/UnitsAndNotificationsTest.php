<?php

use App\Models\{BusinessUnit, Course, Customer, Role, User};
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{Artisan, DB, Hash};

final class UnitsAndNotificationsTest extends TestCase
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

    public function test_full_admin_crud_operations_lms_complaints_and_customer_notifications(): void
    {
        $adminRoleId = Role::where('slug', 'super_admin')->firstOrFail()->id;
        $customerRoleId = Role::where('slug', 'customer')->firstOrFail()->id;

        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@rachi.ao',
            'password' => Hash::make('AdminPass2026!'),
            'role_id' => $adminRoleId,
            'status' => 'active',
        ]);
        $clientUser = User::create([
            'name' => 'Empresa Cliente Teste',
            'email' => 'cliente.teste@rachi.ao',
            'phone' => '+244923111222',
            'password' => Hash::make('ClientPass2026!'),
            'role_id' => $customerRoleId,
            'status' => 'active',
        ]);
        Customer::create(['user_id' => $clientUser->id, 'type' => 'company', 'company_name' => 'Empresa Cliente Teste', 'phone' => '+244923111222', 'status' => 'active']);

        // 1. Sync 19 official services + Create/Edit/Toggle/Delete Service
        $sync = $this->actingAs($admin)->postJson('/admin/services/sync-official')->assertOk()->assertJsonPath('success', true);
        $this->assertGreaterThanOrEqual(19, count($sync->json('services')));

        $createdSrv = $this->actingAs($admin)->postJson('/admin/services/create', [
            'nome' => 'Auditoria Cloud',
            'business_unit_id' => BusinessUnit::where('slug', 'tec')->value('id'),
            'precoBase' => 'AOA 200.000,00',
            'descricao' => 'Auditoria completa.',
        ])->assertOk()->assertJsonPath('success', true);
        $srvId = $createdSrv->json('service.id');
        $this->actingAs($admin)->postJson("/admin/services/{$srvId}/update", ['nome' => 'Auditoria Cloud Pro'])->assertOk()->assertJsonPath('service.nome', 'Auditoria Cloud Pro');
        $this->actingAs($admin)->postJson("/admin/services/{$srvId}/toggle-status")->assertOk()->assertJsonPath('status', 'Inativo');
        $this->actingAs($admin)->postJson("/admin/services/{$srvId}/delete")->assertOk()->assertJsonPath('success', true);

        // 2. Unit Operations CRUD (RH, Print, Tec, Academy)
        $createdOp = $this->actingAs($admin)->postJson('/admin/operations/create', [
            'unit_slug' => 'capital',
            'module' => 'processo_rh',
            'title' => 'Legalização GUE — Empresa Cliente Teste',
            'client_name' => 'Empresa Cliente Teste',
            'service_type' => 'Constituição e legalização',
            'stage' => 'GUE / Admissibilidade',
            'amount' => 185000,
        ])->assertOk()->assertJsonPath('success', true);
        $opId = $createdOp->json('operation.id');
        $this->actingAs($admin)->getJson('/admin/operations?unit=capital')->assertOk()->assertJsonCount(1, 'operations');
        $this->actingAs($admin)->postJson("/admin/operations/{$opId}/update", ['stage' => 'NIF AGT'])->assertOk()->assertJsonPath('operation.stage', 'NIF AGT');

        // 3. Academy LMS Modules & Lessons CRUD
        $course = Course::create([
            'business_unit_id' => BusinessUnit::where('slug', 'academy')->value('id'),
            'name' => 'Excel Corporativo',
            'slug' => 'excel-corporativo',
            'price' => 45000,
            'status' => 'published',
        ]);
        $mod = $this->actingAs($admin)->postJson("/admin/academy/courses/{$course->id}/modules/create", ['title' => 'Módulo 1: Tabelas Dinâmicas'])->assertOk();
        $modId = $mod->json('module.id');
        $this->actingAs($admin)->postJson("/admin/academy/modules/{$modId}/update", ['title' => 'Módulo 1: Tabelas & Dashboards'])->assertOk()->assertJsonPath('module.title', 'Módulo 1: Tabelas & Dashboards');
        $lesson = $this->actingAs($admin)->postJson("/admin/academy/modules/{$modId}/lessons/create", ['title' => 'Aula 1: Dashboard', 'video_url' => 'https://example.com/v1', 'duration_minutes' => 35])->assertOk();
        $lessonId = $lesson->json('lesson.id');
        $this->actingAs($admin)->postJson("/admin/academy/lessons/{$lessonId}/update", ['title' => 'Aula 1: Dashboard Pro', 'duration_minutes' => 45, 'content' => 'https://rachi.ao/guia.pdf'])->assertOk()->assertJsonPath('lesson.duration_minutes', 45);
        $this->actingAs($admin)->getJson("/admin/academy/courses/{$course->id}/curriculum")->assertOk()->assertJsonCount(1, 'modules');
        $this->actingAs($admin)->postJson("/admin/academy/lessons/{$lessonId}/delete")->assertOk()->assertJsonPath('success', true);
        $this->actingAs($admin)->postJson("/admin/academy/modules/{$modId}/delete")->assertOk()->assertJsonPath('success', true);

        // 4. Customer Notification with Official Attachment Upload/Download + Portal Read
        $fakePdf = UploadedFile::fake()->create('certidao-agt.pdf', 12, 'application/pdf');
        $up = $this->actingAs($admin)->post('/admin/notifications/upload', ['file' => $fakePdf])->assertOk()->assertJsonPath('success', true);
        $attUrl = $up->json('attachment_url');
        $this->assertNotEmpty($attUrl);

        $send = $this->actingAs($admin)->postJson('/admin/notifications/send', [
            'unit_slug' => 'capital',
            'client_name' => 'Empresa Cliente Teste',
            'client_email' => 'cliente.teste@rachi.ao',
            'title' => 'NIF AGT Emitido',
            'message' => 'A sua certidão já está disponível para download.',
            'attachment_url' => $attUrl,
            'attachment_name' => 'certidao-agt.pdf',
            'operation_id' => $opId,
        ])->assertOk()->assertJsonPath('success', true);
        $this->assertStringContainsString('https://wa.me/244923111222', (string) $send->json('whatsapp_url'));

        // Client reads notification and downloads attachment in Portal
        $myNotifs = $this->actingAs($clientUser)->getJson('/api/my/notifications')->assertOk()->assertJsonPath('unread_count', 1);
        $notifId = $myNotifs->json('notifications.0.id');
        $this->actingAs($clientUser)->get($attUrl)->assertOk();
        $this->actingAs($clientUser)->postJson("/api/my/notifications/{$notifId}/read")->assertOk()->assertJsonPath('success', true);
        $this->actingAs($clientUser)->getJson('/api/my/notifications')->assertOk()->assertJsonPath('unread_count', 0);

        // 5. Talent Bank CRUD (D1/Laravel)
        $tal = $this->actingAs($admin)->postJson('/admin/capital/talents/create', [
            'nome' => 'Ana Silva',
            'email' => 'ana@talento.ao',
            'especialidade' => 'Contabilidade',
            'nivel' => 'Sénior',
        ])->assertOk()->assertJsonPath('success', true);
        $talId = $tal->json('talent.id');
        $this->actingAs($admin)->getJson('/admin/capital/talents')->assertOk()->assertJsonCount(1, 'talents');
        $this->actingAs($admin)->postJson("/admin/capital/talents/{$talId}/update", ['stage' => 'Entrevista'])->assertOk()->assertJsonPath('talent.stage', 'Entrevista');
        $this->actingAs($admin)->postJson("/admin/capital/talents/{$talId}/delete")->assertOk()->assertJsonPath('success', true);

        // 6. Live Chat Admin Persistence
        $this->actingAs($admin)->postJson('/admin/live-chat/sess_test_1/reply', ['text' => 'Olá, em que posso ajudar?'])->assertOk()->assertJsonPath('success', true);
        $this->actingAs($admin)->getJson('/admin/live-chat/conversations')->assertOk()->assertJsonCount(1, 'conversations');
        $this->actingAs($admin)->postJson('/admin/live-chat/sess_test_1/mode', ['ai_mode' => 'ai_handling', 'status' => 'online'])->assertOk()->assertJsonPath('success', true);
        $this->actingAs($admin)->postJson('/admin/live-chat/sess_test_1/delete')->assertOk()->assertJsonPath('success', true);
        $this->actingAs($admin)->getJson('/admin/live-chat/conversations')->assertOk()->assertJsonCount(0, 'conversations');

        // 7. Print Production Queue -> Client Portal visibility, auto-notify & Prova Digital approval
        $printOp = $this->actingAs($admin)->postJson('/admin/operations/create', [
            'unit_slug' => 'print',
            'module' => 'producao_print',
            'title' => 'Cartões de Visita Corporativos',
            'client_name' => 'Empresa Cliente Teste',
            'service_type' => 'Impressão Offset',
            'stage' => 'Briefing',
            'meta' => ['client_email' => 'cliente.teste@rachi.ao', 'protocol' => 'PRT-2026-999'],
        ])->assertOk()->assertJsonPath('success', true);
        $printOpId = $printOp->json('operation.id');
        $this->actingAs($admin)->postJson("/admin/operations/{$printOpId}/update", ['stage' => 'Prova Digital', 'notify_client' => true])->assertOk()->assertJsonPath('operation.stage', 'Prova Digital');
        $this->actingAs($clientUser)->getJson('/api/my/operations')->assertOk()->assertJsonPath('operations.0.stage', 'Prova Digital');
        $this->actingAs($clientUser)->postJson("/api/my/operations/{$printOpId}/proof-decision", ['decision' => 'approve'])->assertOk()->assertJsonPath('operation.stage', 'Aprovado');
        $this->actingAs($admin)->postJson("/admin/operations/{$printOpId}/delete")->assertOk()->assertJsonPath('success', true);

        // Cleanup op
        $this->actingAs($admin)->postJson("/admin/operations/{$opId}/delete")->assertOk()->assertJsonPath('success', true);
    }
}
