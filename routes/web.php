<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'));
Route::get('/login', fn () => view('auth.login'))->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Customer dashboard
Route::middleware('auth')->group(function () {
    Route::get('/my-account', [App\Http\Controllers\Customer\DashboardController::class, 'index']);
});

// Print routes (web session auth)
Route::middleware('auth')->group(function () {
    Route::get('/print/booking/{booking}', [App\Http\Controllers\Api\V1\BookingController::class, 'printPdf']);
});

// Public booking flow
Route::get('/search', [PublicController::class, 'search']);
Route::get('/booking/{id}', [PublicController::class, 'checkout']);
Route::get('/booking/{id}/confirmation', [PublicController::class, 'confirmation']);
Route::get('/booking/{id}/print', [PublicController::class, 'printBooking']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/routes', [DashboardController::class, 'page'])->defaults('page', 'routes');
    Route::get('/buses', [DashboardController::class, 'page'])->defaults('page', 'buses');
    Route::get('/trips', [DashboardController::class, 'page'])->defaults('page', 'trips');
    Route::get('/bookings', [DashboardController::class, 'page'])->defaults('page', 'bookings');
    Route::get('/cities', [DashboardController::class, 'page'])->defaults('page', 'cities');
    Route::get('/districts', [DashboardController::class, 'page'])->defaults('page', 'districts');
    Route::get('/divisions', [DashboardController::class, 'page'])->defaults('page', 'divisions');
    Route::get('/companies', [DashboardController::class, 'page'])->defaults('page', 'companies');
    Route::get('/branches', [DashboardController::class, 'page'])->defaults('page', 'branches');
    Route::get('/agents', [DashboardController::class, 'page'])->defaults('page', 'agents');
    Route::get('/drivers', [DashboardController::class, 'page'])->defaults('page', 'drivers');
    Route::get('/users', [DashboardController::class, 'page'])->defaults('page', 'users');
    Route::get('/roles', [DashboardController::class, 'page'])->defaults('page', 'roles');
    Route::get('/permissions', [DashboardController::class, 'page'])->defaults('page', 'permissions');
    Route::get('/reports', [DashboardController::class, 'page'])->defaults('page', 'reports');
    Route::get('/schedule', [DashboardController::class, 'page'])->defaults('page', 'schedule');
    Route::get('/seat-layouts', [DashboardController::class, 'page'])->defaults('page', 'seat-layouts');
    Route::get('/tickets', [DashboardController::class, 'page'])->defaults('page', 'tickets');
    Route::get('/online-payments', [DashboardController::class, 'page'])->defaults('page', 'online-payments');
    Route::get('/payments', [DashboardController::class, 'page'])->defaults('page', 'payments');
    Route::get('/customers', [DashboardController::class, 'page'])->defaults('page', 'customers');
    Route::get('/notifications', [DashboardController::class, 'page'])->defaults('page', 'notifications');
    Route::get('/settings', [DashboardController::class, 'page'])->defaults('page', 'settings');
    Route::get('/settings/preferences', [DashboardController::class, 'page'])->defaults('page', 'settings-preferences');
    Route::get('/settings/menus', [DashboardController::class, 'page'])->defaults('page', 'settings-menus');
    Route::get('/settings/ai-chatbot', [DashboardController::class, 'page'])->defaults('page', 'settings-ai-chatbot');
    Route::get('/accounting/revenue', [DashboardController::class, 'page'])->defaults('page', 'accounting-revenue');
    Route::get('/accounting/expenses', [DashboardController::class, 'page'])->defaults('page', 'accounting-expenses');
    Route::get('/accounting/journal', [DashboardController::class, 'page'])->defaults('page', 'accounting-journal');
    Route::get('/accounting/cashbook', [DashboardController::class, 'page'])->defaults('page', 'accounting-cashbook');
    Route::get('/accounting/profitloss', [DashboardController::class, 'page'])->defaults('page', 'accounting-profitloss');
    Route::get('/accounting/balancesheet', [DashboardController::class, 'page'])->defaults('page', 'accounting-balancesheet');
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
});

Route::get('/api/documentation', fn () => view('swagger'));
Route::get('/api/openapi.json', [App\Http\Controllers\Api\V1\DocumentationController::class, 'openapi']);
