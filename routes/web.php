<?php

use App\Http\Controllers\TaxController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaxController::class, 'index'])->name('home');

Route::prefix('taxes')->name('taxes.')->group(function () {
    Route::get('/', [TaxController::class, 'index'])->name('index');
    Route::post('/search', [TaxController::class, 'search'])->name('search');
    Route::get('/results', [TaxController::class, 'results'])->name('results');
});

Route::prefix('payments')->name('payments.')->group(function () {
    Route::get('/checkout/{debt}', [PaymentController::class, 'checkout'])->name('checkout');
    Route::post('/process', [PaymentController::class, 'store'])->name('store');
    Route::get('/success/{transaction}', [PaymentController::class, 'success'])->name('success');
});
