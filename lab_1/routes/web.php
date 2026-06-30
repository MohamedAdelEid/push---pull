<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\PollingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PollingController::class, 'index']);
Route::get('/short-polling', [PollingController::class, 'shortPolling']);
Route::get('/long-polling', [PollingController::class, 'longPolling']);
Route::get('/websocket', [ChatController::class, 'index']);

Route::post('/api/messages', [PollingController::class, 'send']);
Route::get('/api/short-poll', [PollingController::class, 'shortPoll']);
Route::get('/api/long-poll', [PollingController::class, 'longPoll']);
Route::post('/api/chat/messages', [ChatController::class, 'send']);
