<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\RenewalController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('services', ServiceController::class);
    Route::resource('providers', ProviderController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('accounts', AccountController::class);

    // Sales Flow
    Route::get('sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('sales', [SaleController::class, 'store'])->name('sales.store');

    // Renewals Flow
    Route::get('renewals/create', [RenewalController::class, 'create'])->name('renewals.create');
    Route::post('renewals', [RenewalController::class, 'store'])->name('renewals.store');

    Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'destroy']);
});

require __DIR__.'/auth.php';
