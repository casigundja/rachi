<?php

use App\Http\Controllers\CloudPageController;
use App\Http\Controllers\CloudApiController;
use Illuminate\Support\Facades\Route;

// Templates and route aliases from the deployed Cloudflare Worker.
foreach (['login' => 'login', 'registro' => 'register', 'academy/login' => 'academy-login',
    'academy-login' => 'academy-login', 'academy/matricula' => 'academy-login',
    'carrinho' => 'cart', 'checkout' => 'cart', 'academy/cursos' => 'courses',
    'tec/produtos' => 'products', 'tec/servicos' => 'services', 'print/servicos' => 'services',
    'print/produtos' => 'products', 'capital/servicos' => 'services', 'capital/produtos' => 'products'] as $path => $page) {
    $route = Route::get('/'.$path, fn () => app(CloudPageController::class)->page($page));
    $names = ['login'=>'login','registro'=>'register','academy/login'=>'academy.login','academy/matricula'=>'academy.enroll',
        'carrinho'=>'cart.index','checkout'=>'checkout.index','academy/cursos'=>'academy.courses',
        'tec/produtos'=>'tec.products','tec/servicos'=>'tec.services','print/servicos'=>'print.services','capital/servicos'=>'capital.services'];
    if (isset($names[$path])) $route->name($names[$path]);
}
Route::get('/academy/cursos/{slug}', [\App\Http\Controllers\Public\CourseController::class, 'show'])->name('academy.course.show');
Route::get('/loja/{slug}', fn () => redirect('/loja'));
Route::get('/solucoes/{unit}', fn (string $unit) => in_array($unit, ['tec', 'print', 'academy', 'capital'], true) ? redirect('/'.$unit) : abort(404));
Route::get('/portal', fn () => redirect('/cliente/dashboard', 301))->middleware('auth');

foreach (['funcionario/dashboard'=>'requests', 'funcionario/pedidos'=>'orders',
    'funcionario/estoque'=>'stock', 'funcionario/solicitacoes'=>'requests'] as $path => $tab) {
    $route = Route::get('/'.$path, fn () => redirect('/cliente/dashboard#'.$tab))->middleware('auth');
    $names = ['funcionario/dashboard'=>'employee.dashboard','funcionario/pedidos'=>'employee.orders',
        'funcionario/estoque'=>'employee.stock','funcionario/solicitacoes'=>'employee.requests'];
    $route->name($names[$path]);
}

foreach (['cliente/dashboard'=>'requests', 'cliente/cursos'=>'courses',
    'cliente/pedidos'=>'orders', 'cliente/orcamentos'=>'quotes',
    'cliente/solicitacoes'=>'requests', 'cliente/solicitacoes/nova'=>'requests'] as $path => $tab) {
    $route = Route::get('/'.$path, fn () => app(CloudPageController::class)->page('cliente-dashboard'))->middleware('auth');
    $names = ['cliente/dashboard'=>'customer.dashboard',
        'cliente/cursos'=>'customer.courses','cliente/pedidos'=>'customer.orders',
        'cliente/orcamentos'=>'customer.quotes','cliente/solicitacoes'=>'customer.requests',
        'cliente/solicitacoes/nova'=>'customer.requests.create'];
    $route->name($names[$path]);
}
Route::get('/cliente', fn () => redirect('/cliente/dashboard'))->middleware('auth');
foreach (['utilizadores'=>'usuarios','funcionarios'=>'usuarios','clientes'=>'clientes','produtos'=>'loja-produtos',
    'servicos'=>'grafica-produtos','cursos'=>'academy-cursos','pedidos'=>'loja-pedidos','solicitacoes'=>'requests','relatorios'=>'relatorios'] as $path=>$tab) {
    Route::get('/admin/'.$path, fn () => redirect('/admin-dashboard#'.$tab))->middleware(['auth','role:admin|super_admin']);
}
foreach (['cliente','funcionario'] as $area) {
    Route::get('/'.$area.'/solicitacoes/{id}', fn () => redirect('/cliente/dashboard#solicitacoes'))->middleware('auth');
}
Route::get('/cliente/pedidos/{id}', fn () => redirect('/cliente/dashboard#pedidos'))->middleware('auth');
Route::get('/health/database', function () {
    \Illuminate\Support\Facades\DB::select('SELECT 1');
    return response()->json(['status' => 'ok', 'engine' => config('database.default')]);
});
Route::get('/api/catalog', [CloudApiController::class,'catalog']);
Route::get('/api/courses/{slug}', [CloudApiController::class,'course']);
Route::get('/api/academy/enrollments', [CloudApiController::class,'enrollments'])->middleware(['auth','role:admin|super_admin']);
Route::middleware('auth')->group(function () {
    Route::post('/solicitacoes/nova', [CloudApiController::class,'createRequest']);
    Route::post('/cliente/solicitacoes', [CloudApiController::class,'createRequest']);
    Route::post('/solicitacoes/{id}/mensagem', [CloudApiController::class,'message']);
    Route::get('/api/my/courses', [CloudApiController::class,'myCourses']);
    Route::get('/api/my/notifications', [CloudApiController::class,'myNotifications']);
    Route::get('/api/my/notifications/file/{id}', [CloudApiController::class,'downloadNotificationFile']);
    Route::post('/api/my/notifications/{id}/read', [CloudApiController::class,'markNotificationRead']);
    Route::post('/api/my/notifications/read-all', [CloudApiController::class,'markAllNotificationsRead']);
    Route::get('/api/my/operations', [CloudApiController::class,'myOperations']);
    Route::post('/api/my/operations/{id}/proof-decision', [CloudApiController::class,'myOperationProofDecision']);
    Route::post('/admin/notifications/upload', [CloudApiController::class,'uploadNotificationFile']);
    Route::post('/admin/notifications/send', [CloudApiController::class,'sendCustomerNotification']);
    Route::get('/api/lessons/{id}', [CloudApiController::class,'lesson']);
    Route::post('/api/lessons/{id}/progress', [CloudApiController::class,'progress']);
    Route::post('/api/account/password', [CloudApiController::class,'password']);
    Route::get('/api/account/2fa/status', [CloudApiController::class,'twoFactorStatus']);
    Route::post('/api/account/2fa/setup', [CloudApiController::class,'twoFactorSetup']);
    Route::post('/api/account/2fa/confirm', [CloudApiController::class,'twoFactorConfirm']);
    Route::post('/api/account/2fa/revoke-devices', [CloudApiController::class,'twoFactorRevokeDevices']);
    Route::get('/api/orders', [CloudApiController::class,'orders']);
    Route::post('/checkout', [CloudApiController::class,'checkout']);
    Route::post('/api/orders/{id}/paid', [CloudApiController::class,'paid']);
    Route::get('/api/quotes', [CloudApiController::class,'quotes']);
    Route::post('/funcionario/orcamentos', [CloudApiController::class,'createQuote']);
    Route::post('/cliente/orcamentos/{id}/aprovar', [CloudApiController::class,'approveQuote']);
    Route::get('/api/requests/{id}', [CloudApiController::class,'requestDetail']);
    Route::post('/api/requests/{id}/status', [CloudApiController::class,'requestStatus']);
    Route::post('/api/requests/{id}/notes', [CloudApiController::class,'requestNote']);
    Route::post('/api/requests/{id}/assign', [CloudApiController::class,'requestAssign']);
    Route::post('/api/requests/{id}/files', [CloudApiController::class,'upload']);
    Route::get('/api/files/{id}', [CloudApiController::class,'file']);
    Route::get('/api/stock', [CloudApiController::class,'stock']);
    Route::get('/admin/users', [CloudApiController::class,'users']);
    Route::post('/admin/users', [CloudApiController::class,'createUser']);
    Route::post('/admin/users/{id}/update', [CloudApiController::class,'updateUser']);
    Route::post('/admin/users/{id}/toggle-status', [CloudApiController::class,'toggleStatusUser']);
    Route::post('/admin/users/{id}/reset-password', [CloudApiController::class,'resetPasswordUser']);
    Route::post('/admin/users/{id}/reset-2fa', [CloudApiController::class,'resetTwoFactorUser']);
    Route::match(['post', 'delete'], '/admin/users/{id}/delete', [CloudApiController::class,'deleteUser']);
    Route::get('/admin/academy/enrollments', [CloudApiController::class,'adminEnrollments']);
    Route::post('/admin/academy/enrollments/create', [CloudApiController::class,'createEnrollment']);
    Route::post('/admin/academy/enrollments/{id}/status', [CloudApiController::class,'updateEnrollmentStatus']);
    Route::match(['post', 'delete'], '/admin/academy/enrollments/{id}/delete', [CloudApiController::class,'deleteEnrollment']);
    Route::get('/admin/data/{entity}', [CloudApiController::class,'adminData']);

    // Paridade de endpoints Admin usados pelo painel (Worker -> Laravel)
    Route::get('/admin/ai/settings', [CloudApiController::class, 'getAiSettings']);
    Route::post('/admin/ai/settings', [CloudApiController::class, 'saveAiSettings']);
    Route::post('/admin/customers/{id}/category', [CloudApiController::class, 'updateCustomerCategory']);
    Route::post('/admin/requests/{id}/delete', [CloudApiController::class, 'deleteRequest']);
    Route::post('/admin/tec/orders/{id}/status', [CloudApiController::class, 'updateTecOrderStatus']);
    Route::get('/admin/services', [CloudApiController::class, 'adminServices']);
    Route::post('/admin/services/create', [CloudApiController::class, 'createAdminService']);
    Route::post('/admin/services/sync-official', [CloudApiController::class, 'syncOfficialServices']);
    Route::post('/admin/services/{id}/update', [CloudApiController::class, 'updateAdminService']);
    Route::post('/admin/services/{id}/toggle-status', [CloudApiController::class, 'toggleAdminServiceStatus']);
    Route::post('/admin/services/{id}/delete', [CloudApiController::class, 'deleteAdminService']);
    Route::get('/admin/complaints', [CloudApiController::class, 'adminComplaints']);
    Route::post('/admin/complaints/{id}/update', [CloudApiController::class, 'updateAdminComplaint']);
    Route::post('/admin/complaints/{id}/delete', [CloudApiController::class, 'deleteAdminComplaint']);
    Route::get('/admin/operations', [CloudApiController::class, 'adminOperations']);
    Route::post('/admin/operations/create', [CloudApiController::class, 'createAdminOperation']);
    Route::post('/admin/operations/{id}/update', [CloudApiController::class, 'updateAdminOperation']);
    Route::post('/admin/operations/{id}/delete', [CloudApiController::class, 'deleteAdminOperation']);
    Route::get('/admin/academy/courses/{id}/curriculum', [CloudApiController::class, 'courseCurriculum']);
    Route::post('/admin/academy/courses/{id}/modules/create', [CloudApiController::class, 'createCourseModule']);
    Route::post('/admin/academy/modules/{id}/update', [CloudApiController::class, 'updateCourseModule']);
    Route::post('/admin/academy/modules/{id}/delete', [CloudApiController::class, 'deleteCourseModule']);
    Route::post('/admin/academy/modules/{id}/lessons/create', [CloudApiController::class, 'createCourseLesson']);
    Route::post('/admin/academy/lessons/{id}/update', [CloudApiController::class, 'updateCourseLesson']);
    Route::post('/admin/academy/lessons/{id}/delete', [CloudApiController::class, 'deleteCourseLesson']);
    Route::get('/admin/tec/products', [CloudApiController::class, 'adminTecProducts']);
    Route::post('/admin/tec/products/{id}/update', [CloudApiController::class, 'updateTecProduct']);
    Route::post('/admin/tec/products/{id}/delete', [CloudApiController::class, 'deleteTecProduct']);
    Route::get('/admin/academy/courses', [CloudApiController::class, 'adminCourses']);
    Route::post('/admin/academy/courses/{id}/update', [CloudApiController::class, 'updateAdminCourse']);
    Route::post('/admin/academy/courses/{id}/delete', [CloudApiController::class, 'deleteAdminCourse']);
    Route::get('/admin/print/products', [CloudApiController::class, 'adminPrintProducts']);
    Route::post('/admin/print/products/sync-catalog', [CloudApiController::class, 'syncPrintCatalog']);
    Route::post('/admin/print/orders/{id}/update', [CloudApiController::class, 'updatePrintService']);
    Route::post('/admin/print/orders/{id}/delete', [CloudApiController::class, 'deletePrintService']);
    Route::post('/admin/capital/jobs/{id}/update', [CloudApiController::class, 'updateCapitalJob']);
    Route::post('/admin/capital/jobs/{id}/delete', [CloudApiController::class, 'deleteCapitalJob']);
    Route::get('/admin/capital/talents', [CloudApiController::class, 'adminTalents']);
    Route::post('/admin/capital/talents/create', [CloudApiController::class, 'createAdminTalent']);
    Route::post('/admin/capital/talents/{id}/update', [CloudApiController::class, 'updateAdminTalent']);
    Route::post('/admin/capital/talents/{id}/delete', [CloudApiController::class, 'deleteAdminTalent']);
    Route::get('/admin/live-chat/conversations', [CloudApiController::class, 'adminLiveChatConversations']);
    Route::post('/admin/live-chat/{sessionId}/reply', [CloudApiController::class, 'adminLiveChatReply']);
    Route::post('/admin/live-chat/{sessionId}/mode', [CloudApiController::class, 'adminLiveChatMode']);
    Route::post('/admin/live-chat/{sessionId}/delete', [CloudApiController::class, 'adminLiveChatDelete']);

    // Aliases para mensagens e status de solicitações (paridade com o Worker)
    Route::get('/admin/solicitacoes/conversas', [\App\Http\Controllers\Public\SolicitacaoApiController::class, 'index']);
    Route::post('/cliente/solicitacoes/{id}/mensagem', [CloudApiController::class,'message']);
    Route::post('/cliente/solicitacoes/{id}/mensagens', [CloudApiController::class,'message']);
    Route::post('/funcionario/solicitacoes/{id}/mensagem', [CloudApiController::class,'message']);
    Route::post('/funcionario/solicitacoes/{id}/mensagens', [CloudApiController::class,'message']);
    Route::post('/admin/solicitacoes/{id}/mensagem', [CloudApiController::class,'message']);
    Route::post('/admin/solicitacoes/{id}/mensagens', [CloudApiController::class,'message']);
    Route::post('/funcionario/solicitacoes/{id}/status', [CloudApiController::class,'requestStatus']);
    Route::post('/admin/solicitacoes/{id}/status', [CloudApiController::class,'requestStatus']);
    Route::post('/funcionario/solicitacoes/{id}/assumir', [CloudApiController::class,'requestAssign']);
});

// Keep the existing local dashboards until their actual published templates can be verified.
// Apply the access checks enforced by the deployed Worker to all dashboard aliases.
foreach (Route::getRoutes() as $route) {
    $uri = $route->uri();
    if ($uri === 'admin-dashboard' || str_starts_with($uri,'admin/')) $route->middleware(['auth','role:admin|super_admin']);
    if (in_array($uri,['dashboard','aluno','aluno-dashboard','academy/dashboard'],true)) {
        $route->middleware(['auth', \App\Http\Middleware\RequireAcademyAccess::class]);
    }
}
Route::get('/admin-dashboard.html', fn () => redirect('/admin-dashboard'))->middleware(['auth','role:admin|super_admin']);
