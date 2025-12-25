<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

Route::get('/spareparts', [App\Http\Controllers\SparepartController::class, 'index'])->name('spareparts.index');
Route::get('/spareparts/{sparepart}', [App\Http\Controllers\SparepartController::class, 'show'])->name('spareparts.show');

Route::middleware(['auth'])->group(function () {
    Route::resource('spareparts', App\Http\Controllers\SparepartController::class)->except(['index', 'show']);
    Route::post('/transactions', [App\Http\Controllers\TransactionController::class, 'store'])->name('transactions.store');
    Route::delete('/transactions/{transaction}', [App\Http\Controllers\TransactionController::class, 'destroy'])->name('transactions.destroy');
});

Route::get('/transactions', [App\Http\Controllers\TransactionController::class, 'index'])->name('transactions.index');

Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
Route::post('/reports/export/word', [App\Http\Controllers\ReportController::class, 'exportWord'])->name('reports.export.word');

Route::get('/login', function () {
    return redirect('/')->withErrors(['username' => 'Silakan login terlebih dahulu.']);
})->name('login');

Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.perform');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::resource('users', App\Http\Controllers\UserController::class);
