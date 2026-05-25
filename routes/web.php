<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Landing\LandingController;

/** Super Admin */

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\InvitationController;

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

Route::get('/', [LandingController::class, 'index'])->name('landing');

/** Authentication Routes */
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');

    Route::get('/invitation/{token}', [InvitationController::class, 'show'])->name('invitation.verify');
    Route::post('/invitation/{token}', [InvitationController::class, 'store'])->name('invitation.store');
});


Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


/** ==================== 
 *  Super Admin Routes
 *  ==================== 
 * */
Route::domain('example.test')
    ->prefix('admin')
    ->middleware(['auth', 'role:super_admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    });



/** ==================== 
 *  Owner Routes
 *  ==================== 
 * */

Route::domain('example.test')
    ->middleware(['auth', 'role:owner'])
    ->group(function () {
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('owner.dashboard');
        Route::resource('/tenants', TenantController::class)->names('owner.tenants');
    });

/** ==================== 
 *  Tenant User Routes
 *  ==================== 
 * */
Route::domain('{tenant}.example.test')->middleware(['auth', 'tenant'])->group(function () {
    Route::prefix('owner')->middleware('role:owner')->group(function () {
        Route::get('/dashboard', [TenantOwnerDashboardController::class, 'index'])->name('tenant-owner.dashboard');

        Route::resource('/rooms', RoomController::class)->names('tenant-owner.rooms');

        Route::resource('/residents', ResidentController::class)->names('tenant-owner.residents');
        Route::post('/residents/{resident}/reactivate', [ResidentController::class, 'reactivate'])->name('tenant-owner.residents.reactivate');

        Route::resource('/bills', BillController::class)->names('tenant-owner.bills');
        Route::patch('/bills/{bill}/mark-paid', [BillController::class, 'markPaid'])->name('tenant-owner.bills.mark-paid');
        Route::patch('/bills/{bill}/cancel', [BillController::class, 'cancel'])->name('tenant-owner.bills.cancel');

        Route::resource('/payments', PaymentController::class)->only(['index', 'show'])->names('tenant-owner.payments');

        Route::get('/settings', [SettingController::class, 'index'])->name('tenant-owner.settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('tenant-owner.settings.update');

        Route::resource('/expenses', ExpenseController::class)->names('tenant-owner.expenses');

        Route::get('/reports', [ReportController::class, 'index'])->name('tenant-owner.reports.index');
    });

    // Route::middleware('role:tenant')
    //     ->get('/tenant/dashboard', function () {
    //         return view('tenant.dashboard.dashboard');
    //     });
});
