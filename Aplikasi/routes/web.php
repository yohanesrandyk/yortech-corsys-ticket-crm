<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TelegramController;
use App\Http\Controllers\MandaysController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TypeController;
use Illuminate\Support\Facades\Route;

// Public Telegram webhook — no auth, no CSRF (excluded in VerifyCsrfToken)
Route::post('/webhook/telegram', [TelegramController::class, 'webhook'])->name('telegram.webhook');

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('ticket.login');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login'])->name('ticket.login.submit');
    Route::post('/register', [AuthController::class, 'register'])->name('ticket.register');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('ticket.logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/telegram/index', [TelegramController::class, 'index'])->name('telegram.index');

    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');
    Route::get('/clients/{clientId}', [ClientController::class, 'show'])->name('clients.show');
    Route::get('/clients/{clientId}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::post('/clients/{clientId}', [ClientController::class, 'update'])->name('clients.update');
    Route::post('/clients/{clientId}/delete', [ClientController::class, 'destroy'])->name('clients.destroy');
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::get('/projects/{projectId}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::post('/projects/{projectId}', [ProjectController::class, 'update'])->name('projects.update');
    Route::post('/projects/{projectId}/delete', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::get('/modules', [ModuleController::class, 'index'])->name('modules.index');
    Route::get('/modules/create', [ModuleController::class, 'create'])->name('modules.create');
    Route::get('/modules/{moduleId}/edit', [ModuleController::class, 'edit'])->name('modules.edit');
    Route::post('/modules', [ModuleController::class, 'store'])->name('modules.store');
    Route::post('/modules/{moduleId}', [ModuleController::class, 'update'])->name('modules.update');
    Route::post('/modules/{moduleId}/delete', [ModuleController::class, 'destroy'])->name('modules.destroy');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('/users/{userId}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::post('/users/{userId}', [UserController::class, 'update'])->name('users.update');
    Route::post('/users/{userId}/delete', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/types', [TypeController::class, 'index'])->name('types.index');
    Route::get('/types/create', [TypeController::class, 'create'])->name('types.create');
    Route::get('/types/{typeId}/edit', [TypeController::class, 'edit'])->name('types.edit');
    Route::post('/types', [TypeController::class, 'store'])->name('types.store');
    Route::post('/types/{typeId}', [TypeController::class, 'update'])->name('types.update');
    Route::post('/types/{typeId}/delete', [TypeController::class, 'destroy'])->name('types.destroy');
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
    Route::get('/roles/{roleId}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::post('/roles/{roleId}', [RoleController::class, 'update'])->name('roles.update');
    Route::post('/roles/{roleId}/delete', [RoleController::class, 'destroy'])->name('roles.destroy');
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
    Route::get('/permissions/{permissionId}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
    Route::post('/permissions/{permissionId}', [PermissionController::class, 'update'])->name('permissions.update');
    Route::post('/permissions/{permissionId}/delete', [PermissionController::class, 'destroy'])->name('permissions.destroy');
    Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
    Route::get('/menus/create', [MenuController::class, 'create'])->name('menus.create');
    Route::get('/menus/{menuId}/edit', [MenuController::class, 'edit'])->name('menus.edit');
    Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
    Route::post('/menus/{menuId}', [MenuController::class, 'update'])->name('menus.update');
    Route::post('/menus/{menuId}/delete', [MenuController::class, 'destroy'])->name('menus.destroy');
    Route::get('/dashboard/retention', [DashboardController::class, 'retention'])->name('dashboard.retention');

    Route::get('/mandays', [MandaysController::class, 'index'])->name('mandays.index');
    Route::get('/mandays/create', [MandaysController::class, 'create'])->name('mandays.create');
    Route::post('/mandays', [MandaysController::class, 'store'])->name('mandays.store');
    Route::get('/mandays/{id}/edit', [MandaysController::class, 'edit'])->name('mandays.edit');
    Route::post('/mandays/{id}', [MandaysController::class, 'update'])->name('mandays.update');
    Route::post('/mandays/{id}/delete', [MandaysController::class, 'destroy'])->name('mandays.destroy');

    Route::get('/ticket', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/ticket/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/ticket', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/ticket/report', [TicketController::class, 'report'])->name('tickets.report');
    Route::get('/ticket/report/export', [TicketController::class, 'exportReport'])->name('tickets.report.export');
    Route::get('/ticket/feedback', [TicketController::class, 'feedback'])->name('tickets.feedback');
    Route::get('/ticket/feedback/export', [TicketController::class, 'exportFeedback'])->name('tickets.feedback.export');
    Route::get('/ticket/invoice', [TicketController::class, 'invoice'])->name('tickets.invoice');
    Route::post('/ticket/invoice/{mandaysId}/create', [TicketController::class, 'storeInvoice'])->name('tickets.invoice.store');
    Route::get('/ticket/invoice/pdf/{invoiceId}', [TicketController::class, 'invoicePdf'])->name('tickets.invoice.pdf');
    Route::post('/ticket/invoice/{invoiceId}/mark-paid', [TicketController::class, 'markInvoicePaid'])->name('tickets.invoice.mark-paid');
    Route::get('/ticket/sla', [TicketController::class, 'slaReport'])->name('tickets.sla');
    Route::get('/ticket/{ticketId}', [TicketController::class, 'show'])->name('tickets.show');
    Route::get('/ticket/{ticketId}/edit', [TicketController::class, 'edit'])->name('tickets.edit');
    Route::post('/ticket/{ticketId}', [TicketController::class, 'update'])->name('tickets.update');
    Route::post('/ticket/{ticketId}/admin-update', [TicketController::class, 'adminUpdate'])->name('tickets.admin.update');
    Route::post('/ticket/{ticketId}/delete', [TicketController::class, 'destroy'])->name('tickets.destroy');
});

Route::fallback(function () {
    return redirect()->route('ticket.login');
});
