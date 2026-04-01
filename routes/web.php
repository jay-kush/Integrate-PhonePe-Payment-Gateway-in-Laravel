<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PhonePeController;
use Illuminate\Support\Facades\Route;

// ── Payment UI ────────────────────────────────────────────────────────────────
Route::get('/', [PaymentController::class, 'index'])->name('payment.form');

Route::get('/payment', function () {
    return view('pay-form'); });
Route::post('/phonepe/pay', [PhonePeController::class, 'makePayment'])->name('phonepe.pay');
Route::get('/phonepe/callback/{orderId}', [PhonePeController::class, 'callback'])->name('phonepe.callback');

// Webhook Route
Route::post('/phonepe/webhook', [PhonePeController::class, 'webhook'])->name('phonepe.webhook');
