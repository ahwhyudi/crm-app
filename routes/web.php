<?php

use App\Http\Controllers\Crm\ActivityController;
use App\Http\Controllers\Crm\ComplaintController;
use App\Http\Controllers\Crm\CustomerController;
use App\Http\Controllers\Crm\DashboardController;
use App\Http\Controllers\Crm\FollowUpController;
use App\Http\Controllers\Crm\LeadController;
use App\Http\Controllers\Crm\OpportunityController;
use App\Http\Controllers\Crm\ReportController;
use App\Http\Controllers\Crm\SettingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Arahkan root "/" langsung ke Dashboard CRM
Route::redirect('/', '/dashboard');

// Jika sudah pakai Laravel Breeze / auth, bungkus grup ini dengan ->middleware(['auth'])
Route::name('crm.')->group(function () {
    // Dashboard & Pencarian Global
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [DashboardController::class, 'search'])->name('search');

    // Pelanggan (export harus di atas resource agar tidak tertangkap sebagai {customer})
    Route::get('/customers/export', [CustomerController::class, 'export'])->name('customers.export');
    Route::resource('customers', CustomerController::class);

    // Prospek & Konversi ke Pelanggan
    Route::post('/leads/{lead}/convert', [LeadController::class, 'convert'])->name('leads.convert');
    Route::resource('leads', LeadController::class);

    // Peluang
    Route::resource('opportunities', OpportunityController::class);

    // Aktivitas, Tindak Lanjut, Pengaduan
    Route::resource('activities', ActivityController::class)->only(['index', 'store', 'destroy']);
    Route::resource('follow-ups', FollowUpController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('complaints', ComplaintController::class)->only(['index', 'store', 'update']);

    // Laporan & Pengaturan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'store'])->name('settings.store');
    Route::delete('/settings/{setting}', [SettingController::class, 'destroy'])->name('settings.destroy');
});

// Route logout untuk form di topbar app.blade.php (hapus jika sudah memakai Breeze/Fortify)
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');