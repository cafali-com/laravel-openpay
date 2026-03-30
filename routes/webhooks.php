<?php

use CafaliCom\LaravelOpenpay\Http\Controllers\WebhookController;
use CafaliCom\LaravelOpenpay\Http\Middleware\VerifyWebhookSignature;
use Illuminate\Support\Facades\Route;

Route::post('openpay/webhooks', WebhookController::class)
    ->middleware(VerifyWebhookSignature::class)
    ->name('openpay.webhooks');
