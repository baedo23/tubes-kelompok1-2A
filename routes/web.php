<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\FoodSurplusController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\RecipientController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', fn() => Auth::check() ? redirect()->route('food-surpluses.index') : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Anggota 1: Merchants
    Route::resource('merchants', MerchantController::class)->except(['show']);
    Route::patch('/merchants/{merchant}/verify', [MerchantController::class, 'verify'])->name('merchants.verify');

    // Anggota 2: Recipients
    Route::resource('recipients', RecipientController::class)->except(['show']);
    Route::patch('/recipients/{recipient}/verify', [RecipientController::class, 'verify'])->name('recipients.verify');

    // Anggota 3: Food Surpluses
    Route::resource('food-surpluses', FoodSurplusController::class)->except(['show']);

    // Anggota 4: Claims
    Route::resource('claims', ClaimController::class)->except(['show']);

    // Anggota 5: Distributions
    Route::resource('distributions', DistributionController::class)->except(['show']);
});