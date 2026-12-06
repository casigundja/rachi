<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

require_once __DIR__.'/../app/helpers.php';

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->encryptCookies(except: [
            'rachi_session',
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\SyncRachiSession::class,
            \App\Http\Middleware\SecurityHeaders::class,
        ]);
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'login',
            'logout',
            'contacto',
            'contacto/*',
            'reclamacoes-e-denuncia',
            'reclamacoes-e-denuncia/*',
            'checkout',
            'solicitacoes',
            'solicitacoes/*',
            'cliente/solicitacoes',
            'cliente/solicitacoes/*',
            'cliente/orcamentos/*',
            'funcionario/solicitacoes',
            'funcionario/solicitacoes/*',
            'admin/solicitacoes',
            'admin/solicitacoes/*',
            'admin/academy',
            'admin/academy/*',
            'admin/users',
            'admin/users/*',
            'admin/tec/*',
            'tec/*',
            'print/solicitar-cotacao',
            'print/solicitar-cotacao/*',
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
