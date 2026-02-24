<?php


use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Money Tracker API Routes
|--------------------------------------------------------------------------
|
| All routes are prefixed with /api
|
*/

// User routes
Route::post('/users', [UserController::class, 'store']);
Route::get('/users/{user}', [UserController::class, 'show']);

// Wallet routes
Route::post('/users/{user}/wallets', [WalletController::class, 'store']);
Route::get('/wallets/{wallet}', [WalletController::class, 'show']);

// Transaction routes
Route::post('/wallets/{wallet}/transactions', [TransactionController::class, 'store']);
