<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EsewaController;

Route::get('/', function () {
    return view('products');
});

Route::post('/pay', [EsewaController::class, 'initiatePayment'])->name('esewa.pay');
Route::get('/success', [EsewaController::class, 'success'])->name('esewa.success');
Route::get('/failure', [EsewaController::class, 'failure'])->name('esewa.failure');
