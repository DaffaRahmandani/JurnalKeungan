<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GeneralLedgerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinancialReportController;

// Halaman Depan (Redirect ke Login)
Route::get('/', function () {
    return redirect()->route('login');
});

// Rute Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Google Auth
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);
});

// Rute Member (Sudah Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/riwayat-jurnal', [JurnalController::class, 'index'])->name('jurnal.index');

    Route::get('reports/general-ledger', [GeneralLedgerController::class, 'index'])->name('reports.general_ledger.index');
    Route::get('reports/general-ledger/report', [GeneralLedgerController::class, 'report'])->name('reports.general_ledger.report');
    Route::get('reports/income-statement', [FinancialReportController::class, 'incomeStatement'])->name('reports.income_statement');
    Route::get('reports/balance-sheet', [FinancialReportController::class, 'balanceSheet'])->name('reports.balance_sheet');

    Route::get('/jurnal/{id}/edit', [JurnalController::class, 'edit'])->name('jurnal.edit');
    Route::put('/jurnal/{id}', [JurnalController::class, 'update'])->name('jurnal.update');
    Route::delete('/jurnal/{id}', [JurnalController::class, 'destroy'])->name('jurnal.destroy');
    Route::post('/akun/store-ajax', [JurnalController::class, 'storeAccountAjax'])->name('account.store.ajax');

    Route::get('/jurnal/export/excel', [JurnalController::class, 'exportExcel'])->name('jurnal.export.excel');
    Route::get('/jurnal/export/pdf', [JurnalController::class, 'exportPdf'])->name('jurnal.export.pdf');

    Route::get('/input-jurnal', [JurnalController::class, 'create'])->name('jurnal.create');
    Route::post('/simpan-jurnal', [JurnalController::class, 'store'])->name('jurnal.simpan');

});
