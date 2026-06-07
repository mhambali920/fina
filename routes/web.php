<?php

use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');

    Route::get('transactions/extract', [TransactionController::class, 'create'])->name('transactions.extract.create');
    Route::post('transactions/extract', [TransactionController::class, 'extractAi'])->name('transactions.extract.store');
});

require __DIR__.'/settings.php';
