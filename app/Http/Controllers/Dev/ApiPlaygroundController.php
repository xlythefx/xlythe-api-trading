<?php

namespace App\Http\Controllers\Dev;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiPlaygroundController extends Controller
{
    public function __construct()
    {
        if (! app()->environment('local')) {
            abort(404);
        }
    }

    public static function apiRouteCatalog(): array
    {
        return [
            [
                'section' => 'public',
                'folder' => 'routes/api.php — public (no auth)',
                'routes' => [
                    ['method' => 'POST', 'path' => '/api/register', 'handler' => 'AuthController@register', 'resource' => 'JSON + token', 'description' => 'name, email, password; optional referral_code'],
                    ['method' => 'POST', 'path' => '/api/login', 'handler' => 'AuthController@login', 'resource' => 'JSON + token', 'description' => 'email, password'],
                    ['method' => 'GET', 'path' => '/api/public/signals', 'handler' => 'PublicController@signals', 'resource' => 'JSON', 'description' => 'Public signals feed'],
                    ['method' => 'GET', 'path' => '/api/public/equity', 'handler' => 'PublicController@equity', 'resource' => 'JSON', 'description' => 'Public equity'],
                    ['method' => 'GET', 'path' => '/api/public/strategies', 'handler' => 'PublicController@strategies', 'resource' => 'JSON', 'description' => 'Public strategies'],
                ],
            ],
            [
                'section' => 'admin',
                'folder' => 'routes/api.php — admin (no Sanctum; secure via admin UI / code)',
                'routes' => [
                    ['method' => 'GET', 'path' => '/api/admin/assets', 'handler' => 'AdminController@assets', 'resource' => 'JSON', 'description' => 'Marketplace assets'],
                    ['method' => 'PUT', 'path' => '/api/admin/assets/{id}/status', 'handler' => 'AdminController@updateAssetStatus', 'resource' => 'JSON', 'description' => 'enabled: boolean — replace {id}'],
                    ['method' => 'GET', 'path' => '/api/admin/dashboard', 'handler' => 'AdminController@dashboard', 'resource' => 'JSON', 'description' => 'Admin dashboard'],
                    ['method' => 'GET', 'path' => '/api/admin/analytics', 'handler' => 'AdminController@analytics', 'resource' => 'JSON', 'description' => 'Analytics'],
                    ['method' => 'GET', 'path' => '/api/admin/positions/closed', 'handler' => 'AdminController@positionsClosed', 'resource' => 'JSON', 'description' => 'Closed positions'],
                    ['method' => 'GET', 'path' => '/api/admin/positions/open', 'handler' => 'AdminController@positionsOpen', 'resource' => 'JSON', 'description' => 'Open positions'],
                    ['method' => 'GET', 'path' => '/api/admin/affiliate-verifications', 'handler' => 'AffiliateVerificationController@adminIndex', 'resource' => 'JSON', 'description' => 'List verifications'],
                    ['method' => 'PUT', 'path' => '/api/admin/affiliate-verifications/{id}', 'handler' => 'AffiliateVerificationController@adminUpdate', 'resource' => 'JSON', 'description' => 'status, admin_notes — replace {id}'],
                    ['method' => 'GET', 'path' => '/api/admin/users', 'handler' => 'AdminController@users', 'resource' => 'JSON', 'description' => 'Paginated users; ?search=&status=&affiliate_status=&per_page='],
                    ['method' => 'PUT', 'path' => '/api/admin/users/{id}', 'handler' => 'AdminController@updateUser', 'resource' => 'JSON', 'description' => 'name, email, password?, status? — replace {id}'],
                    ['method' => 'PUT', 'path' => '/api/admin/users/{id}/status', 'handler' => 'AdminController@updateUserStatus', 'resource' => 'JSON', 'description' => 'status: active|suspended — replace {id}'],
                    ['method' => 'DELETE', 'path' => '/api/admin/users/{id}', 'handler' => 'AdminController@deleteUser', 'resource' => '—', 'description' => 'Replace {id}'],
                    ['method' => 'GET', 'path' => '/api/admin/config', 'handler' => 'AdminController@getConfig', 'resource' => 'JSON', 'description' => 'SystemConfig row'],
                    ['method' => 'PUT', 'path' => '/api/admin/config', 'handler' => 'AdminController@updateConfig', 'resource' => 'JSON', 'description' => 'Partial system_config fields'],
                ],
            ],
            [
                'section' => 'user',
                'folder' => 'routes/api.php — auth:sanctum (user)',
                'routes' => [
                    ['method' => 'POST', 'path' => '/api/logout', 'handler' => 'AuthController@logout', 'resource' => 'JSON', 'description' => 'Bearer token'],
                    ['method' => 'GET', 'path' => '/api/user', 'handler' => 'AuthController@user', 'resource' => 'User JSON', 'description' => 'Current user'],
                    ['method' => 'PUT', 'path' => '/api/user/profile', 'handler' => 'AuthController@updateProfile', 'resource' => 'JSON', 'description' => 'name, email'],
                    ['method' => 'PUT', 'path' => '/api/user/password', 'handler' => 'AuthController@changePassword', 'resource' => 'JSON', 'description' => 'current_password, password, password_confirmation'],
                    ['method' => 'POST', 'path' => '/api/affiliate-verification', 'handler' => 'AffiliateVerificationController@store', 'resource' => 'multipart', 'description' => 'exchange, exchange_uid, screenshot (file) — use Postman/curl'],
                    ['method' => 'GET', 'path' => '/api/affiliate-verification', 'handler' => 'AffiliateVerificationController@show', 'resource' => 'JSON', 'description' => 'User verifications'],
                ],
            ],
            [
                'section' => 'binance',
                'folder' => 'routes/api.php — /api/binance (auth:sanctum)',
                'routes' => [
                    ['method' => 'GET', 'path' => '/api/binance/accounts', 'handler' => 'BinanceController@accounts', 'resource' => 'JSON', 'description' => 'List accounts'],
                    ['method' => 'POST', 'path' => '/api/binance/accounts', 'handler' => 'BinanceController@addAccount', 'resource' => 'JSON', 'description' => 'api_key, secret_key, name, demo'],
                    ['method' => 'PUT', 'path' => '/api/binance/accounts/{apiKey}', 'handler' => 'BinanceController@updateAccount', 'resource' => 'JSON', 'description' => 'name?, secret_key? — replace {apiKey}'],
                    ['method' => 'DELETE', 'path' => '/api/binance/accounts/{apiKey}', 'handler' => 'BinanceController@deleteAccount', 'resource' => '—', 'description' => 'Soft-delete — replace {apiKey}'],
                    ['method' => 'GET', 'path' => '/api/binance/positions', 'handler' => 'BinanceController@positions', 'resource' => 'JSON', 'description' => 'Open positions'],
                    ['method' => 'GET', 'path' => '/api/binance/past-positions/daily-pnl', 'handler' => 'BinanceController@pastPositionsDailyPnl', 'resource' => 'JSON', 'description' => 'Daily PnL rollup'],
                    ['method' => 'GET', 'path' => '/api/binance/past-positions', 'handler' => 'BinanceController@pastPositions', 'resource' => 'JSON', 'description' => 'Closed positions'],
                    ['method' => 'GET', 'path' => '/api/binance/transactions', 'handler' => 'BinanceController@transactions', 'resource' => 'JSON', 'description' => 'Deposits / withdrawals'],
                ],
            ],
            [
                'section' => 'mexc',
                'folder' => 'routes/api.php — /api/mexc (auth:sanctum)',
                'routes' => [
                    ['method' => 'GET', 'path' => '/api/mexc/accounts', 'handler' => 'MexcController@accounts', 'resource' => 'JSON', 'description' => 'List MEXC accounts'],
                    ['method' => 'POST', 'path' => '/api/mexc/accounts', 'handler' => 'MexcController@addAccount', 'resource' => 'JSON', 'description' => 'api_key, secret_key, name, demo'],
                    ['method' => 'PUT', 'path' => '/api/mexc/accounts/{apiKey}', 'handler' => 'MexcController@updateAccount', 'resource' => 'JSON', 'description' => 'name?, secret_key? — replace {apiKey}'],
                    ['method' => 'DELETE', 'path' => '/api/mexc/accounts/{apiKey}', 'handler' => 'MexcController@deleteAccount', 'resource' => '—', 'description' => 'Soft-delete — replace {apiKey}'],
                    ['method' => 'GET', 'path' => '/api/mexc/positions', 'handler' => 'MexcController@positions', 'resource' => 'JSON', 'description' => 'Open positions'],
                    ['method' => 'GET', 'path' => '/api/mexc/past-positions', 'handler' => 'MexcController@pastPositions', 'resource' => 'JSON', 'description' => 'Closed positions'],
                ],
            ],
            [
                'section' => 'bybit',
                'folder' => 'routes/api.php — /api/bybit (auth:sanctum)',
                'routes' => [
                    ['method' => 'GET', 'path' => '/api/bybit/accounts', 'handler' => 'BybitController@accounts', 'resource' => 'JSON', 'description' => 'List Bybit accounts'],
                    ['method' => 'POST', 'path' => '/api/bybit/accounts', 'handler' => 'BybitController@addAccount', 'resource' => 'JSON', 'description' => 'api_key, secret_key, name, demo'],
                    ['method' => 'PUT', 'path' => '/api/bybit/accounts/{apiKey}', 'handler' => 'BybitController@updateAccount', 'resource' => 'JSON', 'description' => 'name?, secret_key? — replace {apiKey}'],
                    ['method' => 'DELETE', 'path' => '/api/bybit/accounts/{apiKey}', 'handler' => 'BybitController@deleteAccount', 'resource' => '—', 'description' => 'Soft-delete — replace {apiKey}'],
                    ['method' => 'GET', 'path' => '/api/bybit/positions', 'handler' => 'BybitController@positions', 'resource' => 'JSON', 'description' => 'Open positions'],
                    ['method' => 'GET', 'path' => '/api/bybit/past-positions/daily-pnl', 'handler' => 'BybitController@pastPositionsDailyPnl', 'resource' => 'JSON', 'description' => 'Daily PnL rollup'],
                    ['method' => 'GET', 'path' => '/api/bybit/past-positions', 'handler' => 'BybitController@pastPositions', 'resource' => 'JSON', 'description' => 'Closed positions'],
                ],
            ],
        ];
    }

    public function index()
    {
        return view('dev.api-playground', [
            'catalog' => self::apiRouteCatalog(),
        ]);
    }

    public function issueToken(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid credentials.'], 422);
        }

        $user  = Auth::user();
        $token = $user->createToken('api-playground')->plainTextToken;
        Auth::logout();

        return response()->json(['token' => $token, 'token_type' => 'Bearer']);
    }
}
