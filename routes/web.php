<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Crm\ActivityController;
use App\Http\Controllers\Crm\ComplaintController;
use App\Http\Controllers\Crm\CustomerController;
use App\Http\Controllers\Crm\DashboardController;
use App\Http\Controllers\Crm\FollowUpController;
use App\Http\Controllers\Crm\LeadController;
use App\Http\Controllers\Crm\OpportunityController;
use App\Http\Controllers\Crm\OpsTravelOrderController;
use App\Http\Controllers\Crm\ReportController;
use App\Http\Controllers\Crm\SearchController;
use App\Http\Controllers\Crm\SettingController;
use App\Http\Controllers\Crm\TravelOrderController;
use App\Http\Controllers\Crm\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = Auth::user();
    if ($user && method_exists($user, 'isOpsRole') && $user->isOpsRole()) {
        return redirect()->route('crm.ops.travel-orders.index');
    }

    return redirect()->route('crm.dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
    Route::post('/setup-admin', [LoginController::class, 'setupInitialAdmin'])->name('setup-admin.store');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user && method_exists($user, 'isOpsRole') && $user->isOpsRole()) {
        return redirect()->route('crm.ops.travel-orders.index');
    }

    return redirect()->route('crm.dashboard');
})
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->prefix('crm')->name('crm.')->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user && method_exists($user, 'isOpsRole') && $user->isOpsRole()) {
            return redirect()->route('crm.ops.travel-orders.index');
        }

        return app()->call([app(DashboardController::class), 'index']);
    })->name('dashboard');
    Route::get('/search', [SearchController::class, 'index'])->name('search');

    Route::get('/ops/surat-jalan', [OpsTravelOrderController::class, 'index'])->name('ops.travel-orders.index');
    Route::post('/ops/surat-jalan/{travelOrder}/items/{item}/proof', [OpsTravelOrderController::class, 'storeProof'])->name('ops.travel-orders.proof.store');

    Route::get('/customers/export', [CustomerController::class, 'export'])->name('customers.export');
    Route::resource('customers', CustomerController::class);
    Route::post('/customers/{customer}/contacts', [CustomerController::class, 'storeContact'])->name('customers.contacts.store');

    Route::get('/travel-orders/export', [TravelOrderController::class, 'export'])->name('travel-orders.export');
    Route::get('/travel-orders/{travelOrder}/pdf', [TravelOrderController::class, 'pdf'])->name('travel-orders.pdf');
    Route::get('/travel-orders/proofs/{proof}/image', [TravelOrderController::class, 'proofImage'])->name('travel-orders.proof.image');
    Route::resource('travel-orders', TravelOrderController::class)->only(['index', 'store', 'show', 'update', 'destroy']);

    Route::resource('leads', LeadController::class)->except(['create', 'edit']);
    Route::post('/leads/{lead}/convert', [LeadController::class, 'convert'])->name('leads.convert');

    Route::resource('opportunities', OpportunityController::class)->except(['create', 'edit']);

    Route::resource('activities', ActivityController::class)->only(['index', 'store', 'destroy']);

    Route::resource('follow-ups', FollowUpController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::resource('complaints', ComplaintController::class)->only(['index', 'store', 'update']);

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'store'])->name('settings.store');
    Route::put('/settings/{setting}', [SettingController::class, 'update'])->name('settings.update');
    Route::delete('/settings/{setting}', [SettingController::class, 'destroy'])->name('settings.destroy');

    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
});
