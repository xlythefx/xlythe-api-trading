<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BinanceAccount;
use App\Models\BinancePastPosition;
use App\Models\BinancePosition;
use App\Models\BinanceTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BinanceController extends Controller
{
    public function accounts(Request $request)
    {
        $uni_id   = $request->user()->uni_id;
        $accounts = BinanceAccount::where('uni_id', $uni_id)
            ->whereNull('deleted_at')
            ->get();

        return response()->json(['data' => $accounts]);
    }

    public function addAccount(Request $request)
    {
        $data = $request->validate([
            'api_key'    => 'required|string|unique:binance_accounts,api_key',
            'secret_key' => 'required|string',
            'name'       => 'required|string|max:255',
            'demo'       => 'required|boolean',
        ]);

        $account = BinanceAccount::create([
            'api_key'         => $data['api_key'],
            'uni_id'          => $request->user()->uni_id,
            'secret_key'      => $data['secret_key'],
            'name'            => $data['name'],
            'demo'            => $data['demo'] ? 1 : 0,
            'enabled'         => 1,
            'balance'         => 0,
            'initial_deposit' => 0,
            'currency_type'   => 'USDT',
            'created_at'      => now(),
        ]);

        return response()->json(['message' => 'Account added.', 'data' => $account], 201);
    }

    public function updateAccount(Request $request, string $apiKey)
    {
        $uni_id  = $request->user()->uni_id;
        $account = BinanceAccount::where('api_key', $apiKey)
            ->where('uni_id', $uni_id)
            ->whereNull('deleted_at')
            ->firstOrFail();

        $data = $request->validate([
            'name'       => 'sometimes|string|max:255',
            'secret_key' => 'sometimes|string',
        ]);

        $account->update($data);

        return response()->json(['message' => 'Account updated.', 'data' => $account->fresh()]);
    }

    public function deleteAccount(Request $request, string $apiKey)
    {
        $uni_id  = $request->user()->uni_id;
        $account = BinanceAccount::where('api_key', $apiKey)
            ->where('uni_id', $uni_id)
            ->whereNull('deleted_at')
            ->firstOrFail();

        $account->update(['deleted_at' => now()]);

        return response()->json(['message' => 'Account removed.']);
    }

    public function positions(Request $request)
    {
        $uni_id = $request->user()->uni_id;

        $apiKeys = BinanceAccount::where('uni_id', $uni_id)
            ->whereNull('deleted_at')
            ->pluck('api_key');

        $positions = BinancePosition::whereIn('api_key', $apiKeys)
            ->get();

        return response()->json(['data' => $positions]);
    }

    public function pastPositions(Request $request)
    {
        $uni_id = $request->user()->uni_id;

        $apiKeys = BinanceAccount::where('uni_id', $uni_id)
            ->whereNull('deleted_at')
            ->pluck('api_key');

        $pastPositions = BinancePastPosition::whereIn('api_key', $apiKeys)
            ->orderByDesc('closed_at')
            ->get();

        return response()->json(['data' => $pastPositions]);
    }

    /**
     * Sum realized PnL per calendar day for the authenticated user's Binance accounts.
     */
    public function pastPositionsDailyPnl(Request $request)
    {
        $validated = $request->validate([
            'year'  => 'sometimes|integer|min:2000|max:2100',
            'month' => 'sometimes|integer|min:1|max:12',
        ]);

        $year  = (int) ($validated['year'] ?? now()->year);
        $month = (int) ($validated['month'] ?? now()->month);

        $uni_id = $request->user()->uni_id;

        $apiKeys = BinanceAccount::where('uni_id', $uni_id)
            ->whereNull('deleted_at')
            ->pluck('api_key');

        if ($apiKeys->isEmpty()) {
            return response()->json(['data' => []]);
        }

        $rows = BinancePastPosition::query()
            ->whereIn('api_key', $apiKeys)
            ->whereNotNull('closed_at')
            ->whereYear('closed_at', $year)
            ->whereMonth('closed_at', $month)
            ->select(
                DB::raw('DATE(closed_at) as date'),
                DB::raw('SUM(realized_pnl) as total_pnl'),
                DB::raw('COUNT(*) as trade_count'),
            )
            ->groupBy(DB::raw('DATE(closed_at)'))
            ->orderBy('date')
            ->get();

        $data = $rows->map(function ($row) {
            return [
                'date'        => Carbon::parse($row->date)->toDateString(),
                'total_pnl'   => (string) $row->total_pnl,
                'trade_count' => (int) $row->trade_count,
            ];
        });

        return response()->json(['data' => $data]);
    }

    public function transactions(Request $request)
    {
        $uni_id = $request->user()->uni_id;

        $apiKeys = BinanceAccount::where('uni_id', $uni_id)
            ->whereNull('deleted_at')
            ->pluck('api_key');

        $transactions = BinanceTransaction::whereIn('api_key', $apiKeys)
            ->orderByDesc('created_at')
            ->get();

        return response()->json(['data' => $transactions]);
    }
}
