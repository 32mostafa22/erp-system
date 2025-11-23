<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\LabOrderController;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\SampleController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\ValidationController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\AccountingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Admin\TestController as AdminTestController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Patients Routes
    Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
    Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
    Route::get('/patients/search', [PatientController::class, 'search'])->name('patients.search');
    Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
    Route::post('/patients/duplicate-check', [PatientController::class, 'duplicateCheck'])->name('patients.duplicate-check');

    // Lab Orders Routes
    Route::get('/lab-orders', [LabOrderController::class, 'index'])->name('lab-orders.index');
    Route::get('/lab-orders/create', [LabOrderController::class, 'create'])->name('lab-orders.create');
    Route::post('/lab-orders', [LabOrderController::class, 'store'])->name('lab-orders.store');
    Route::get('/lab-orders/{labOrder}', [LabOrderController::class, 'show'])->name('lab-orders.show');
    Route::get('/lab-orders/{labOrder}/invoice', [LabOrderController::class, 'printInvoice'])->name('lab-orders.print-invoice');

    // Barcode Routes
    Route::get('/barcodes/{labOrder}', [BarcodeController::class, 'print'])->name('barcodes.print');

    // Samples Routes
    Route::get('/samples/receive', [SampleController::class, 'receive'])->name('samples.receive');
    Route::post('/samples/scan', [SampleController::class, 'scan'])->name('samples.scan');
    Route::post('/samples/{labOrderTest}/confirm', [SampleController::class, 'confirm'])->name('samples.confirm');

    // Results Routes
    Route::get('/results/entry', [ResultController::class, 'entry'])->name('results.entry');
    Route::get('/results/entry/{labOrder}', [ResultController::class, 'entryOrder'])->name('results.entry-order');
    Route::post('/results', [ResultController::class, 'store'])->name('results.store');

    // Validation Routes
    Route::get('/validations', [ValidationController::class, 'index'])->name('validations.index');
    Route::get('/validations/{labOrder}', [ValidationController::class, 'show'])->name('validations.show');
    Route::post('/validations/{labOrder}/approve', [ValidationController::class, 'approve'])->name('validations.approve');
    Route::post('/validations/{labOrder}/send-back', [ValidationController::class, 'sendBack'])->name('validations.send-back');

    // Print Routes
    Route::get('/prints/{labOrder}/results', [PrintController::class, 'printResults'])->name('prints.results');
    Route::get('/prints/{labOrder}/pdf', [PrintController::class, 'generatePDF'])->name('prints.pdf');

    // Accounting Routes
    Route::get('/accounting/doctors', [AccountingController::class, 'doctorAccounts'])->name('accounting.doctors');
    Route::get('/accounting/companies', [AccountingController::class, 'companyAccounts'])->name('accounting.companies');
    Route::get('/accounting/payments', [AccountingController::class, 'payments'])->name('accounting.payments');

    // Reports Routes
    Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
    Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPDF'])->name('reports.export-pdf');
    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('tests', AdminTestController::class);
        Route::resource('users', AdminUserController::class);
        Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
    });
});
