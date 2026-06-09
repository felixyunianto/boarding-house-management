<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Landing\LandingController;

/** Super Admin */

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\Admin\TenantController as AdminTenantController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\InvitationController;
use App\Http\Controllers\Auth\ResetPasswordController;

/** Owner */

use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\TenantController;

/** Tenant Owner */

use App\Http\Controllers\TenantOwner\DashboardController as TenantOwnerDashboardController;
use App\Http\Controllers\TenantOwner\ExpenseController;
use App\Http\Controllers\TenantOwner\PaymentController;
use App\Http\Controllers\TenantOwner\ResidentController;
use App\Http\Controllers\TenantOwner\RoomController;
use App\Http\Controllers\TenantOwner\BillController;
use App\Http\Controllers\TenantOwner\ReportController;
use App\Http\Controllers\TenantOwner\SettingController;

/** Tenant */

use App\Http\Controllers\Tenant\DashboardController as TenantDashboardController;
use App\Http\Controllers\Tenant\BillController as TenantBillController;
use App\Http\Controllers\Tenant\PaymentController as TenantPaymentController;
use App\Http\Controllers\Tenant\ProfileController;
use App\Http\Controllers\Webhook\MidtransWebhookController;

Route::get('/', [LandingController::class, 'index'])->name('landing');

/** ==================== 
 *  Midtrans Webhook
 *  ==================== 
 * */
Route::match(['GET', 'POST'], '/webhooks/midtrans', [MidtransWebhookController::class, 'handle'])->name('webhooks.midtrans');

/** Authentication Routes */
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');

    Route::get('/invitation/{token}', [InvitationController::class, 'show'])->name('invitation.verify');
    Route::post('/invitation/{token}', [InvitationController::class, 'store'])->name('invitation.store');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('/reset-password', [ResetPasswordController::class, 'store'])
        ->name('password.update');
});


Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


/** ==================== 
 *  Super Admin Routes
 *  ==================== 
 * */
Route::domain('jagacost.test')
    ->prefix('admin')
    ->middleware(['auth', 'role:super_admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('/owners', OwnerController::class)->only(['index', 'show']);
        Route::patch('/owners/{owner}/toggle-status', [OwnerController::class, 'toggleStatus'])->name('owners.toggle-status');

        Route::resource('tenants', AdminTenantController::class)->only(['index', 'show']);
        Route::patch('tenants/{tenant}/toggle-status', [AdminTenantController::class, 'toggleStatus'])->name('tenants.toggle-status');

        // Route::resource('payments', AdminPaymentController::class)->only(['index', 'show']);
    });



/** ==================== 
 *  Owner Routes
 *  ==================== 
 * */

Route::domain('jagacost.test')
    ->middleware(['auth', 'role:owner'])
    ->group(function () {
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('owner.dashboard');
        Route::resource('/tenants', TenantController::class)->names('owner.tenants');
    });

/** ==================== 
 *  Tenant User Routes
 *  ==================== 
 * */
Route::domain('{tenant}.jagacost.test')->middleware(['auth', 'tenant'])->group(function () {
    Route::prefix('owner')->middleware('role:owner')->group(function () {
        Route::get('/dashboard', [TenantOwnerDashboardController::class, 'index'])->name('tenant-owner.dashboard');

        Route::resource('/rooms', RoomController::class)->names('tenant-owner.rooms');
        Route::post('/rooms/{room}/reactivate', [RoomController::class, 'activate'])->name('tenant-owner.rooms.activate');

        Route::resource('/residents', ResidentController::class)->names('tenant-owner.residents');
        Route::post('/residents/{resident}/reactivate', [ResidentController::class, 'reactivate'])->name('tenant-owner.residents.reactivate');

        Route::resource('/bills', BillController::class)->names('tenant-owner.bills');
        Route::patch('/bills/{bill}/mark-paid', [BillController::class, 'markPaid'])->name('tenant-owner.bills.mark-paid');
        Route::patch('/bills/{bill}/cancel', [BillController::class, 'cancel'])->name('tenant-owner.bills.cancel');

        Route::resource('/payments', PaymentController::class)->only(['index', 'show'])->names('tenant-owner.payments');

        Route::get('/settings', [SettingController::class, 'index'])->name('tenant-owner.settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('tenant-owner.settings.update');

        // Route::resource('/expenses', ExpenseController::class)->names('tenant-owner.expenses');

        // Route::get('/reports', [ReportController::class, 'index'])->name('tenant-owner.reports.index');
        // Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('tenant-owner.reports.export.pdf');
        // Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('tenant-owner.reports.export.excel');
    });

    Route::middleware('role:tenant')->group(function () {
        Route::get('/dashboard', [TenantDashboardController::class, 'index'])->name('tenant.dashboard');

        Route::get('/bills', [TenantBillController::class, 'index'])->name('tenant.bills.index');
        Route::get('/bills/{bill}', [TenantBillController::class, 'show'])->name('tenant.bills.show');
        Route::post('/bills/{bill}/pay', [TenantBillController::class, 'pay'])->name('tenant.bills.pay');
        Route::get('/bills/{bill}/invoice', [TenantBillController::class, 'invoice'])->name('tenant.bills.invoice');

        Route::get('/payments', [TenantPaymentController::class, 'index'])->name('tenant.payments.index');
        Route::get('/payments/finish', [TenantPaymentController::class, 'finish'])->name('tenant.payments.finish');
        Route::get('/payments/pending', [TenantPaymentController::class, 'pending'])->name('tenant.payments.pending');
        Route::get('/payments/error', [TenantPaymentController::class, 'error'])->name('tenant.payments.error');
        Route::get('/payments/{payment}', [TenantPaymentController::class, 'show'])->name('tenant.payments.show');
        Route::get('/payments/{payment}/receipt', [TenantPaymentController::class, 'receipt'])->name('tenant.payments.receipt');


        Route::get('/profile', [ProfileController::class, 'index'])->name('tenant.profile.index');
        Route::put('/profile', [ProfileController::class, 'update'])->name('tenant.profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('tenant.profile.password');
    });
});
