<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\MaximWalletController;
use App\Http\Controllers\MoneyAllocationController;
use App\Http\Controllers\PlatformWalletController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/offline', function () {
    return view('offline');
})->name('offline');

Route::middleware(['auth'])->group(function () {
    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Pendapatan (Harian)
    Route::resource('incomes', IncomeController::class);

    // 3. Pengeluaran & Kategori
    Route::resource('expenses', ExpenseController::class);
    Route::resource('categories', ExpenseCategoryController::class);

    // 4. Saldo Aplikasi (multi-platform) - ROUTE ORDER MATTERS: specific before parameterized
    Route::get('/wallet/platforms', [PlatformWalletController::class, 'platforms'])->name('wallet.platforms');
    Route::post('/wallet/platforms', [PlatformWalletController::class, 'storePlatform'])->name('wallet.platforms.store');
    Route::get('/wallet/platforms/{platform}/edit', [PlatformWalletController::class, 'editPlatform'])->name('wallet.platforms.edit');
    Route::put('/wallet/platforms/{platform}', [PlatformWalletController::class, 'updatePlatform'])->name('wallet.platforms.update');
    Route::delete('/wallet/platforms/{platform}', [PlatformWalletController::class, 'destroyPlatform'])->name('wallet.platforms.destroy');

    Route::get('/wallet', [PlatformWalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet', [PlatformWalletController::class, 'store'])->name('wallet.store');
    Route::get('/wallet/{transaction}/edit', [PlatformWalletController::class, 'edit'])->name('wallet.edit');
    Route::put('/wallet/{transaction}', [PlatformWalletController::class, 'update'])->name('wallet.update');
    Route::delete('/wallet/{transaction}', [PlatformWalletController::class, 'destroy'])->name('wallet.destroy');

    // Legacy maxim-wallet routes untuk backward compatibility
    Route::get('/maxim-wallet', [MaximWalletController::class, 'index'])->name('maxim-wallet.index');
    Route::post('/maxim-wallet', [MaximWalletController::class, 'store'])->name('maxim-wallet.store');
    Route::post('/maxim-wallet/initial-balance', [MaximWalletController::class, 'updateInitialBalance'])->name('maxim-wallet.initial-balance');
    Route::delete('/maxim-wallet/{transaction}', [MaximWalletController::class, 'destroy'])->name('maxim-wallet.destroy');

    // 5. Alokasi Uang
    Route::resource('allocations', MoneyAllocationController::class);
    Route::post('/allocations/{allocation}/deposit', [MoneyAllocationController::class, 'deposit'])->name('allocations.deposit');
    Route::post('/allocations/{allocation}/withdraw', [MoneyAllocationController::class, 'withdraw'])->name('allocations.withdraw');

    // 6. Laporan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');

    // 7. Pengaturan
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/locale', [SettingsController::class, 'updateLocale'])->name('settings.locale');
    Route::post('/settings/reset-history', [SettingsController::class, 'resetHistory'])->name('settings.reset-history');
    Route::get('/settings/tutorial', [SettingsController::class, 'tutorial'])->name('settings.tutorial');
    Route::get('/settings/help-center', [SettingsController::class, 'helpCenter'])->name('settings.help-center');
    Route::get('/settings/faq', [SettingsController::class, 'faq'])->name('settings.faq');
    Route::get('/settings/terms', [SettingsController::class, 'terms'])->name('settings.terms');
    Route::get('/settings/privacy', [SettingsController::class, 'privacy'])->name('settings.privacy');
    Route::get('/settings/about', [SettingsController::class, 'about'])->name('settings.about');
    Route::get('/settings/rating', [SettingsController::class, 'rating'])->name('settings.rating');
    Route::post('/settings/rating', [SettingsController::class, 'storeRating'])->name('settings.rating.store');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
