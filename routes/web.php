<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.app');
});
// Route::get('/dashboard', function () { return view('dashboard');})->name('crm.dashboard');
Route::view('/dashboard', 'dashboard.index')->name('crm.dashboard');
Route::view('/customers', 'customers.index')->name('crm.customers.index');
Route::view('/leads', 'leads.index')->name('crm.leads.index');
Route::view('/opportunities', 'opportunities.index')->name('crm.opportunities.index');
Route::view('/opportunities', 'opportunities.index')->name('crm.opportunities.index');
route::get('/activities', [App\Http\Controllers\Crm\ActivityController::class, 'index'])->name('crm.activities.index');
