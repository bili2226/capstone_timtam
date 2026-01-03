<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\AuthController::class, 'showWelcome'])->name('welcome');
Route::get('/login/admin', [App\Http\Controllers\AuthController::class, 'showAdminLogin'])->name('login.admin');
Route::get('/login/guest', [App\Http\Controllers\AuthController::class, 'showGuestLogin'])->name('login.guest');

// Retain generic login POST for form submission
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.perform');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Registration Routes (Redirects to guest login post-register)
Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register.perform');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('spareparts', App\Http\Controllers\SparepartController::class)->except(['index', 'show']);
    Route::get('/spareparts', [App\Http\Controllers\SparepartController::class, 'index'])->name('spareparts.index');
    Route::get('/spareparts/{sparepart}', [App\Http\Controllers\SparepartController::class, 'show'])->name('spareparts.show');

    Route::post('/transactions', [App\Http\Controllers\TransactionController::class, 'store'])->name('transactions.store');
    Route::delete('/transactions/{transaction}', [App\Http\Controllers\TransactionController::class, 'destroy'])->name('transactions.destroy');
    Route::get('/transactions', [App\Http\Controllers\TransactionController::class, 'index'])->name('transactions.index');

    Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/export/word', [App\Http\Controllers\ReportController::class, 'exportWord'])->name('reports.export.word');

    Route::resource('users', App\Http\Controllers\UserController::class);
});
