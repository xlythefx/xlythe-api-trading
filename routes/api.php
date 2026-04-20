<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AffiliateVerificationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BinanceController;
use App\Http\Controllers\Api\BybitController;
use App\Http\Controllers\Api\FlaskController;
use App\Http\Controllers\Api\MexcController;
use App\Http\Controllers\Api\PublicController;
use Illuminate\Support\Facades\Route;

// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Public (no auth) — powers the signals + marketplace public pages
Route::prefix('public')->group(function () {
    Route::get('/signals',    [PublicController::class, 'signals']);
    Route::get('/equity',     [PublicController::class, 'equity']);
    Route::get('/strategies', [PublicController::class, 'strategies']);
});

// Admin (no auth — protected by adminCode in the URL on the frontend)
Route::prefix('admin')->group(function () {
    Route::get   ('/assets',             [AdminController::class, 'assets']);
    Route::post  ('/assets',             [AdminController::class, 'createAsset']);
    Route::put   ('/assets/{id}',        [AdminController::class, 'updateAsset']);
    Route::put   ('/assets/{id}/status', [AdminController::class, 'updateAssetStatus']);
    Route::delete('/assets/{id}',        [AdminController::class, 'deleteAsset']);
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/analytics', [AdminController::class, 'analytics']);
    Route::get('/positions/closed', [AdminController::class, 'positionsClosed']);
    Route::get('/positions/open', [AdminController::class, 'positionsOpen']);
    Route::get('/affiliate-verifications',      [AffiliateVerificationController::class, 'adminIndex']);
    Route::put('/affiliate-verifications/{id}', [AffiliateVerificationController::class, 'adminUpdate']);

    Route::get   ('/users',             [AdminController::class, 'users']);
    Route::put   ('/users/{id}',        [AdminController::class, 'updateUser']);
    Route::put   ('/users/{id}/status', [AdminController::class, 'updateUserStatus']);
    Route::delete('/users/{id}',        [AdminController::class, 'deleteUser']);

    Route::get('/config', [AdminController::class, 'getConfig']);
    Route::put('/config', [AdminController::class, 'updateConfig']);
});

// Flask bot (server-to-server, shared secret)
Route::middleware('flask.secret')->prefix('flask')->group(function () {
    // Shared
    Route::get ('/assets',         [FlaskController::class, 'assets']);
    Route::post('/balance',        [FlaskController::class, 'updateBalance']);  // supports ?broker=binance|mexc|bybit
    Route::get ('/verified-users', [FlaskController::class, 'verifiedUsers']);

    // Binance
    Route::get ('/binance-accounts',      [FlaskController::class, 'binanceAccounts']);
    Route::post('/positions',             [FlaskController::class, 'insertPositions']);
    Route::post('/past-position',         [FlaskController::class, 'insertPastPosition']);
    Route::post('/transactions',          [FlaskController::class, 'insertTransactions']);

    // MEXC
    Route::get ('/mexc-accounts',         [FlaskController::class, 'mexcAccounts']);
    Route::post('/mexc-positions',        [FlaskController::class, 'insertMexcPositions']);
    Route::post('/mexc-past-position',    [FlaskController::class, 'insertMexcPastPosition']);

    // Bybit
    Route::get ('/bybit-accounts',        [FlaskController::class, 'bybitAccounts']);
    Route::post('/bybit-positions',       [FlaskController::class, 'insertBybitPositions']);
    Route::post('/bybit-past-position',   [FlaskController::class, 'insertBybitPastPosition']);
});

// Authenticated
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout',           [AuthController::class, 'logout']);
    Route::get('/user',              [AuthController::class, 'user']);
    Route::put('/user/profile',      [AuthController::class, 'updateProfile']);
    Route::put('/user/password',     [AuthController::class, 'changePassword']);

    Route::post('/affiliate-verification', [AffiliateVerificationController::class, 'store']);
    Route::get('/affiliate-verification',  [AffiliateVerificationController::class, 'show']);

    Route::prefix('binance')->group(function () {
        Route::get   ('/accounts',                 [BinanceController::class, 'accounts']);
        Route::post  ('/accounts',                 [BinanceController::class, 'addAccount']);
        Route::put   ('/accounts/{key}',           [BinanceController::class, 'updateAccount']);
        Route::delete('/accounts/{key}',           [BinanceController::class, 'deleteAccount']);
        Route::get   ('/positions',                [BinanceController::class, 'positions']);
        Route::get   ('/past-positions/daily-pnl', [BinanceController::class, 'pastPositionsDailyPnl']);
        Route::get   ('/past-positions',           [BinanceController::class, 'pastPositions']);
        Route::get   ('/transactions',             [BinanceController::class, 'transactions']);
    });

    Route::prefix('mexc')->group(function () {
        Route::get   ('/accounts',                 [MexcController::class, 'accounts']);
        Route::post  ('/accounts',                 [MexcController::class, 'addAccount']);
        Route::put   ('/accounts/{key}',           [MexcController::class, 'updateAccount']);
        Route::delete('/accounts/{key}',           [MexcController::class, 'deleteAccount']);
        Route::get   ('/positions',                [MexcController::class, 'positions']);
        Route::get   ('/past-positions',           [MexcController::class, 'pastPositions']);
    });

    Route::prefix('bybit')->group(function () {
        Route::get   ('/accounts',                 [BybitController::class, 'accounts']);
        Route::post  ('/accounts',                 [BybitController::class, 'addAccount']);
        Route::put   ('/accounts/{key}',           [BybitController::class, 'updateAccount']);
        Route::delete('/accounts/{key}',           [BybitController::class, 'deleteAccount']);
        Route::get   ('/positions',                [BybitController::class, 'positions']);
        Route::get   ('/past-positions/daily-pnl', [BybitController::class, 'pastPositionsDailyPnl']);
        Route::get   ('/past-positions',           [BybitController::class, 'pastPositions']);
    });
});
