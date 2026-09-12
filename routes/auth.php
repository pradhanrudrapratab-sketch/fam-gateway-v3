<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\FirebaseAuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', fn () => view('auth.register'))->name('register');
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('auth/firebase', [FirebaseAuthController::class, 'login'])->middleware('throttle:10,1')->name('firebase.login');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
