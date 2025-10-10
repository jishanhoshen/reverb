<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

// Chat API routes (no CSRF protection needed)
Route::post('/chat/send', [Controller::class, 'sendMessage']);
Route::get('/chat/history', [Controller::class, 'getChatHistory']);

// Test route
Route::get('/test', function () {
    return response()->json(['message' => 'API is working!']);
});
