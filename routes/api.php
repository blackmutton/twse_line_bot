<?php

use App\Http\Controllers\Api;
use Illuminate\Support\Facades\Route;

Route::post('line/webhook', [Api\WebhookController::class, 'handle']);
