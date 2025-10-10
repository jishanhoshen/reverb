<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

Route::get('/', function () {
    return view('welcome');
});

// Chat API routes (no CSRF protection)
Route::post('/api/chat/send', [Controller::class, 'sendMessage'])->withoutMiddleware(['web']);
Route::get('/api/chat/history', [Controller::class, 'getChatHistory'])->withoutMiddleware(['web']);

// Test broadcast route
Route::get('/broadcast', function () {
    // Test message to specific mobile
    broadcast(new App\Events\MessageEvent('Test message from server', '01757808214', '01757808215'));
    
    // Also test to test channel
    broadcast(new App\Events\MessageEvent('Test message to test channel', '01757808214'));
    
    return 'Broadcast sent!';
});
