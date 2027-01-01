<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\BalanceController;
use App\Controllers\ExpenseController;
use App\Controllers\HomeController;
use App\Controllers\IncomeController;
use App\Controllers\SettingsController;
use App\Middleware\AuthRequiredMiddleware;
use App\Middleware\CsrfGuardMiddleware;
use App\Middleware\GuestOnlyMiddleware;
use Framework\App;

return static function (App $app): void {
    $app->get('/', [HomeController::class, 'index'], [AuthRequiredMiddleware::class]);
    $app->get('/login', [AuthController::class, 'loginForm'], [GuestOnlyMiddleware::class]);
    $app->post('/login', [AuthController::class, 'login'], [GuestOnlyMiddleware::class, CsrfGuardMiddleware::class]);
    $app->get('/register', [AuthController::class, 'registerForm'], [GuestOnlyMiddleware::class]);
    $app->post('/register', [AuthController::class, 'register'], [GuestOnlyMiddleware::class, CsrfGuardMiddleware::class]);
    $app->post('/logout', [AuthController::class, 'logout'], [AuthRequiredMiddleware::class, CsrfGuardMiddleware::class]);
    $app->get('/income', [IncomeController::class, 'createForm'], [AuthRequiredMiddleware::class]);
    $app->post('/income', [IncomeController::class, 'create'], [AuthRequiredMiddleware::class, CsrfGuardMiddleware::class]);
    $app->get('/income/{id}/edit', [IncomeController::class, 'editForm'], [AuthRequiredMiddleware::class]);
    $app->post('/income/{id}/edit', [IncomeController::class, 'update'], [AuthRequiredMiddleware::class, CsrfGuardMiddleware::class]);
    $app->post('/income/{id}/delete', [IncomeController::class, 'delete'], [AuthRequiredMiddleware::class, CsrfGuardMiddleware::class]);
    $app->get('/expense', [ExpenseController::class, 'createForm'], [AuthRequiredMiddleware::class]);
    $app->post('/expense', [ExpenseController::class, 'create'], [AuthRequiredMiddleware::class, CsrfGuardMiddleware::class]);
    $app->get('/expense/{id}/edit', [ExpenseController::class, 'editForm'], [AuthRequiredMiddleware::class]);
    $app->post('/expense/{id}/edit', [ExpenseController::class, 'update'], [AuthRequiredMiddleware::class, CsrfGuardMiddleware::class]);
    $app->post('/expense/{id}/delete', [ExpenseController::class, 'delete'], [AuthRequiredMiddleware::class, CsrfGuardMiddleware::class]);
    $app->get('/balance', [BalanceController::class, 'index'], [AuthRequiredMiddleware::class]);
    $app->get('/settings', [SettingsController::class, 'index'], [AuthRequiredMiddleware::class]);
    $app->post('/settings/profile', [SettingsController::class, 'updateProfile'], [AuthRequiredMiddleware::class, CsrfGuardMiddleware::class]);
    $app->post('/settings/password', [SettingsController::class, 'changePassword'], [AuthRequiredMiddleware::class, CsrfGuardMiddleware::class]);
    $app->post('/settings/{type}/create', [SettingsController::class, 'createDictionaryEntry'], [AuthRequiredMiddleware::class, CsrfGuardMiddleware::class]);
    $app->post('/settings/{type}/{id}/rename', [SettingsController::class, 'renameDictionaryEntry'], [AuthRequiredMiddleware::class, CsrfGuardMiddleware::class]);
    $app->post('/settings/{type}/{id}/deactivate', [SettingsController::class, 'deactivateDictionaryEntry'], [AuthRequiredMiddleware::class, CsrfGuardMiddleware::class]);
};
