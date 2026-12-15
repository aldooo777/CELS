<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Kampus\BillingController;

Route::post(
    '/midtrans/notification',
    [BillingController::class, 'notification']
)->name('midtrans.notification');
