<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaymentController::class, 'index'])->name('payment.index');
Route::get('/remita/billers/{billerId}/services', [PaymentController::class, 'services'])
    ->where('billerId', '[A-Za-z0-9_-]+')
    ->name('payment.biller-services');
