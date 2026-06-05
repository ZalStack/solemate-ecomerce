<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::post('/payment/notification', [PaymentController::class, 'notification'])->name('api.payment.notification');
