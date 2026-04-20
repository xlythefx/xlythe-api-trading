<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MexcAccount;
use App\Models\MexcPastPosition;
use App\Models\MexcPosition;
use Illuminate\Http\Request;

class MexcController extends Controller
{
    public function accounts(Request $request)
    {
        $uni_id   = $request->user()->uni_id;
        $accounts = MexcAccount::where('uni_id', $uni_id)
            ->whereNull('deleted_at')
            ->get();

        $meta = [
            'count' => $accounts->count(),
        ];
        if ($accounts->isEmpty()) {
            $meta['hint'] = 'No MEXC accounts for this user. POST /api/mexc/accounts adds one. If POST returns "api key has already been taken", that key is stored for another user (or was soft-deleted); use GET /api/user to confirm uni_id or DELETE the old row first.';
        }

        $safe = $accounts->map(static function (MexcAccount $a) {
            return $a->only([
                'api_key', 'uni_id', 'name', 'balance', 'initial_deposit',
                'currency_type', 'created_at', 'deleted_at', 'demo', 'enabled',
            ]);
        });

        return response()->json([
            'data' => $safe,
            'meta' => $meta,
        ]);
    }

    public function addAccount(Request $request)
    {
        $data = $request->validate([
            'api_key'    => 'required|string|unique:mexc_accounts,api_key',
            'secret_key' => 'required|string',
            'name'       => 'required|string|max:255',
            'demo'       => 'required|boolean',
        ]);

        $account = MexcAccount::create([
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
        $account = MexcAccount::where('api_key', $apiKey)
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
        $account = MexcAccount::where('api_key', $apiKey)
            ->where('uni_id', $uni_id)
            ->whereNull('deleted_at')
            ->firstOrFail();

        $account->update(['deleted_at' => now()]);

        return response()->json(['message' => 'Account removed.']);
    }

    public function positions(Request $request)
    {
        $uni_id  = $request->user()->uni_id;
        $apiKeys = MexcAccount::where('uni_id', $uni_id)
            ->whereNull('deleted_at')
            ->pluck('api_key');

        $positions = MexcPosition::whereIn('api_key', $apiKeys)->get();

        return response()->json(['data' => $positions]);
    }

    public function pastPositions(Request $request)
    {
        $uni_id  = $request->user()->uni_id;
        $apiKeys = MexcAccount::where('uni_id', $uni_id)
            ->whereNull('deleted_at')
            ->pluck('api_key');

        $pastPositions = MexcPastPosition::whereIn('api_key', $apiKeys)
            ->orderByDesc('closed_at')
            ->get();

        return response()->json(['data' => $pastPositions]);
    }
}
