<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Only for people who are not logged in.
Route::middleware('guest')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    // At most 5 tries a minute, to slow down password guessing.
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', fn () => request()->user());
});

// Used by Postman: send this value back in the X-CSRF-TOKEN header.
Route::get('/csrf-token', fn () => ['token' => csrf_token()]);
