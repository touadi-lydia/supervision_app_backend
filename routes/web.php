<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/reset-password/{token}', function () {
    return response()->json(['message' => 'Use the mobile app to reset your password']);
})->name('password.reset');