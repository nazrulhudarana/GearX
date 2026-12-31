<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebhookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/webhooks/pathao', [WebhookController::class, 'pathao']);
Route::post('/webhooks/steadfast', [WebhookController::class, 'steadfast']);
Route::post('/webhooks/redx', [WebhookController::class, 'redx']);