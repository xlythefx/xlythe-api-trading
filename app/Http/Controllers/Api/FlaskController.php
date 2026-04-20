<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AffiliateVerification;
use App\Models\Asset;
use App\Models\BinanceAccount;
use App\Models\BinancePastPosition;
use App\Models\BinancePosition;
use App\Models\BinanceTransaction;
use App\Models\BybitAccount;
use App\Models\BybitPastPosition;
use App\Models\BybitPosition;
use App\Models\MexcAccount;
use App\Models\MexcPastPosition;
use App\Models\MexcPosition;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlaskController extends Controller
{
    // ─── Binance ────────────────────────────────────────────────────────────

    public function binanceAccounts()
    {
        $accounts = BinanceAccount::query()
            ->whereNull('deleted_at')
            ->where('enabled', 1)
            ->get([
                'api_key', 'secret_key', 'uni_id', 'name',
                'balance', 'initial_deposit', 'currency_type', 'demo', 'enabled',
            ]);

        return response()->json(['success' => true, 'accounts' => $accounts]);
    }

    public function insertPositions(Request $request)
    {
        $data = $request->validate([
            'accounts'             => 'required|array',
            'accounts.*.api_key'   => 'required|string',
            'accounts.*.uni_id'    => 'required|string',
            'accounts.*.positions' => 'required|array',
        ]);

        $inserted = 0;

        DB::transaction(function () use ($data, &$inserted) {
            foreach ($data['accounts'] as $acct) {
                $apiKey = $acct['api_key'];
                $uniId  = $acct['uni_id'];

                if (!BinanceAccount::where('api_key', $apiKey)->exists()) {
                    continue;
                }

                BinancePosition::where('api_key', $apiKey)->delete();

                foreach ($acct['positions'] as $p) {
                    BinancePosition::create([
                        'api_key'           => $apiKey,
                        'uni_id'            => $uniId,
                        'symbol'            => $p['symbol'] ?? '',
                        'position_side'     => $p['positionSide'] ?? $p['position_side'] ?? 'BOTH',
                        'position_amt'      => $p['positionAmt'] ?? $p['position_amt'] ?? 0,
                        'entry_price'       => $p['entryPrice'] ?? $p['entry_price'] ?? 0,
                        'mark_price'        => $p['markPrice'] ?? $p['mark_price'] ?? 0,
                        'unrealized_profit' => $p['unRealizedProfit'] ?? $p['unrealized_profit'] ?? 0,
                        'notional'          => $p['notional'] ?? 0,
                        'initial_margin'    => $p['initialMargin'] ?? $p['initial_margin'] ?? 0,
                        'maint_margin'      => $p['maintMargin'] ?? $p['maint_margin'] ?? 0,
                        'isolated_margin'   => $p['isolatedMargin'] ?? $p['isolated_margin'] ?? 0,
                        'isolated_wallet'   => $p['isolatedWallet'] ?? $p['isolated_wallet'] ?? 0,
                        'update_time'       => $p['updateTime'] ?? $p['update_time'] ?? 0,
                    ]);
                    $inserted++;
                }
            }
        });

        return response()->json(['success' => true, 'inserted' => $inserted]);
    }

    public function insertPastPosition(Request $request)
    {
        $data = $request->validate([
            'api_key'       => 'required|string',
            'uni_id'        => 'required|string',
            'symbol'        => 'required|string',
            'position_side' => 'required|string',
            'position_amt'  => 'nullable|numeric',
            'entry_price'   => 'nullable|numeric',
            'exit_price'    => 'nullable|numeric',
            'realized_pnl'  => 'nullable|numeric',
            'side'          => 'nullable|string',
            'order_id'      => 'nullable|string',
            'closed_at'     => 'nullable|string',
            'strategy'      => 'nullable|string',
        ]);

        if (!BinanceAccount::where('api_key', $data['api_key'])->exists()) {
            return response()->json(['success' => false, 'message' => 'Unknown api_key'], 404);
        }

        $sideMap = ['BUY' => 1, 'SELL' => 2];
        $sideInt = $sideMap[strtoupper($data['side'] ?? '')] ?? 0;

        $row = BinancePastPosition::create([
            'api_key'       => $data['api_key'],
            'uni_id'        => $data['uni_id'],
            'symbol'        => $data['symbol'],
            'position_side' => $data['position_side'],
            'position_amt'  => $data['position_amt'] ?? 0,
            'entry_price'   => $data['entry_price'] ?? 0,
            'exit_price'    => $data['exit_price'] ?? 0,
            'realized_pnl'  => $data['realized_pnl'] ?? 0,
            'side'          => $sideInt,
            'order_id'      => $data['order_id'] ?? null,
            'closed_at'     => isset($data['closed_at']) ? Carbon::parse($data['closed_at']) : now(),
            'strategy'      => $data['strategy'] ?? null,
        ]);

        return response()->json(['success' => true, 'id' => $row->id]);
    }

    public function insertTransactions(Request $request)
    {
        $data = $request->validate([
            'accounts'                  => 'required|array',
            'accounts.*.api_key'        => 'required|string',
            'accounts.*.uni_id'         => 'required|string',
            'accounts.*.transfers'      => 'required|array',
        ]);

        $inserted = 0;
        $skipped  = 0;

        DB::transaction(function () use ($data, &$inserted, &$skipped) {
            foreach ($data['accounts'] as $acct) {
                $apiKey = $acct['api_key'];
                $uniId  = $acct['uni_id'];

                if (!BinanceAccount::where('api_key', $apiKey)->exists()) {
                    $skipped += count($acct['transfers']);
                    continue;
                }

                foreach ($acct['transfers'] as $t) {
                    $tranId = isset($t['tranId']) ? (string) $t['tranId'] : null;

                    if ($tranId && BinanceTransaction::where('api_key', $apiKey)->where('tran_id', $tranId)->exists()) {
                        $skipped++;
                        continue;
                    }

                    $amount = (float) ($t['amount'] ?? 0);
                    $type   = $amount >= 0 ? 'DEPOSIT' : 'WITHDRAWAL';

                    BinanceTransaction::create([
                        'api_key'          => $apiKey,
                        'uni_id'           => $uniId,
                        'type'             => $type,
                        'amount'           => $amount,
                        'balance_after'    => $t['balance_after'] ?? 0,
                        'tran_id'          => $tranId,
                        'currency'         => $t['asset'] ?? 'USDT',
                        'transaction_time' => $t['time'] ?? null,
                        'info'             => $t['info'] ?? null,
                    ]);
                    $inserted++;
                }
            }
        });

        return response()->json(['success' => true, 'inserted' => $inserted, 'skipped' => $skipped]);
    }

    public function updateBalance(Request $request)
    {
        $data = $request->validate([
            'accounts'                   => 'required|array',
            'accounts.*.api_key'         => 'required|string',
            'accounts.*.balance'         => 'required|numeric',
            'accounts.*.initial_deposit' => 'nullable|numeric',
            'broker'                     => 'nullable|string',
        ]);

        $broker  = strtolower($data['broker'] ?? 'binance');
        $updated = 0;

        $modelClass = match ($broker) {
            'mexc'  => MexcAccount::class,
            'bybit' => BybitAccount::class,
            default => BinanceAccount::class,
        };

        foreach ($data['accounts'] as $a) {
            $account = $modelClass::where('api_key', $a['api_key'])->first();
            if (!$account) {
                continue;
            }
            $account->balance = $a['balance'];
            if (
                isset($a['initial_deposit']) &&
                (is_null($account->initial_deposit) || (float) $account->initial_deposit == 0.0)
            ) {
                $account->initial_deposit = $a['initial_deposit'];
            }
            $account->save();
            $updated++;
        }

        return response()->json(['success' => true, 'updated' => $updated]);
    }

    // ─── MEXC ───────────────────────────────────────────────────────────────

    public function mexcAccounts()
    {
        $accounts = MexcAccount::query()
            ->whereNull('deleted_at')
            ->where('enabled', 1)
            ->get([
                'api_key', 'secret_key', 'uni_id', 'name',
                'balance', 'initial_deposit', 'currency_type', 'demo', 'enabled',
            ]);

        return response()->json(['success' => true, 'accounts' => $accounts]);
    }

    public function insertMexcPositions(Request $request)
    {
        // Futures: snapshot of open positions from MEXC contract API.
        $data = $request->validate([
            'accounts'             => 'required|array',
            'accounts.*.api_key'   => 'required|string',
            'accounts.*.uni_id'    => 'required|string',
            'accounts.*.positions' => 'required|array',
        ]);

        $inserted = 0;

        DB::transaction(function () use ($data, &$inserted) {
            foreach ($data['accounts'] as $acct) {
                $apiKey = $acct['api_key'];
                $uniId  = $acct['uni_id'];

                if (!MexcAccount::where('api_key', $apiKey)->exists()) {
                    continue;
                }

                MexcPosition::where('api_key', $apiKey)->delete();

                foreach ($acct['positions'] as $p) {
                    $holdVol = (float) ($p['holdVol'] ?? $p['hold_vol'] ?? 0);
                    if ($holdVol <= 0) {
                        continue;
                    }
                    MexcPosition::create([
                        'api_key'         => $apiKey,
                        'uni_id'          => $uniId,
                        'symbol'          => $p['symbol'] ?? '',
                        'position_id'     => $p['positionId'] ?? $p['position_id'] ?? null,
                        'position_type'   => (int) ($p['positionType'] ?? $p['position_type'] ?? 1),
                        'open_type'       => (int) ($p['openType'] ?? $p['open_type'] ?? 1),
                        'hold_vol'        => $holdVol,
                        'hold_avg_price'  => $p['holdAvgPrice'] ?? $p['hold_avg_price'] ?? 0,
                        'open_avg_price'  => $p['openAvgPrice'] ?? $p['open_avg_price'] ?? 0,
                        'liquidate_price' => $p['liquidatePrice'] ?? $p['liquidate_price'] ?? 0,
                        'im'              => $p['im'] ?? 0,
                        'oim'             => $p['oim'] ?? 0,
                        'unrealized'      => $p['unrealized'] ?? 0,
                        'realised'        => $p['realised'] ?? 0,
                        'hold_fee'        => $p['holdFee'] ?? $p['hold_fee'] ?? 0,
                        'leverage'        => (int) ($p['leverage'] ?? 1),
                        'margin_ratio'    => $p['marginRatio'] ?? $p['margin_ratio'] ?? 0,
                        'update_time'     => $p['updateTime'] ?? $p['update_time'] ?? 0,
                    ]);
                    $inserted++;
                }
            }
        });

        return response()->json(['success' => true, 'inserted' => $inserted]);
    }

    public function insertMexcPastPosition(Request $request)
    {
        $data = $request->validate([
            'api_key'       => 'required|string',
            'uni_id'        => 'required|string',
            'symbol'        => 'required|string',
            'position_side' => 'nullable|string',
            'position_amt'  => 'nullable|numeric',
            'entry_price'   => 'nullable|numeric',
            'exit_price'    => 'nullable|numeric',
            'realized_pnl'  => 'nullable|numeric',
            'side'          => 'nullable|string',
            'order_id'      => 'nullable|string',
            'closed_at'     => 'nullable|string',
            'strategy'      => 'nullable|string',
        ]);

        if (!MexcAccount::where('api_key', $data['api_key'])->exists()) {
            return response()->json(['success' => false, 'message' => 'Unknown api_key'], 404);
        }

        $sideMap = ['BUY' => 1, 'SELL' => 2];
        $sideInt = $sideMap[strtoupper($data['side'] ?? '')] ?? 0;

        $row = MexcPastPosition::create([
            'api_key'       => $data['api_key'],
            'uni_id'        => $data['uni_id'],
            'symbol'        => $data['symbol'],
            'position_side' => $data['position_side'] ?? 'LONG',
            'position_amt'  => $data['position_amt'] ?? 0,
            'entry_price'   => $data['entry_price'] ?? 0,
            'exit_price'    => $data['exit_price'] ?? 0,
            'realized_pnl'  => $data['realized_pnl'] ?? 0,
            'side'          => $sideInt,
            'order_id'      => $data['order_id'] ?? null,
            'closed_at'     => isset($data['closed_at']) ? Carbon::parse($data['closed_at']) : now(),
            'strategy'      => $data['strategy'] ?? null,
        ]);

        return response()->json(['success' => true, 'id' => $row->id]);
    }

    // ─── Bybit ──────────────────────────────────────────────────────────────

    public function bybitAccounts()
    {
        $accounts = BybitAccount::query()
            ->whereNull('deleted_at')
            ->where('enabled', 1)
            ->get([
                'api_key', 'secret_key', 'uni_id', 'name',
                'balance', 'initial_deposit', 'currency_type', 'demo', 'enabled',
            ]);

        return response()->json(['success' => true, 'accounts' => $accounts]);
    }

    public function insertBybitPositions(Request $request)
    {
        $data = $request->validate([
            'accounts'             => 'required|array',
            'accounts.*.api_key'   => 'required|string',
            'accounts.*.uni_id'    => 'required|string',
            'accounts.*.positions' => 'required|array',
        ]);

        $inserted = 0;

        DB::transaction(function () use ($data, &$inserted) {
            foreach ($data['accounts'] as $acct) {
                $apiKey = $acct['api_key'];
                $uniId  = $acct['uni_id'];

                if (!BybitAccount::where('api_key', $apiKey)->exists()) {
                    continue;
                }

                BybitPosition::where('api_key', $apiKey)->delete();

                foreach ($acct['positions'] as $p) {
                    $size = (float) ($p['size'] ?? 0);
                    if ($size <= 0) {
                        continue;
                    }
                    BybitPosition::create([
                        'api_key'       => $apiKey,
                        'uni_id'        => $uniId,
                        'symbol'        => $p['symbol'] ?? '',
                        'side'          => $p['side'] ?? '',
                        'position_side' => $p['positionSide'] ?? $p['position_side'] ?? '',
                        'size'          => $size,
                        'avg_price'     => $p['avgPrice'] ?? $p['avg_price'] ?? 0,
                        'mark_price'    => $p['markPrice'] ?? $p['mark_price'] ?? 0,
                        'liq_price'     => $p['liqPrice'] ?? $p['liq_price'] ?? 0,
                        'unrealised_pnl'=> $p['unrealisedPnl'] ?? $p['unrealised_pnl'] ?? 0,
                        'leverage'      => $p['leverage'] ?? 1,
                        'position_idx'  => $p['positionIdx'] ?? $p['position_idx'] ?? 0,
                    ]);
                    $inserted++;
                }
            }
        });

        return response()->json(['success' => true, 'inserted' => $inserted]);
    }

    public function insertBybitPastPosition(Request $request)
    {
        $data = $request->validate([
            'api_key'       => 'required|string',
            'uni_id'        => 'required|string',
            'symbol'        => 'required|string',
            'position_side' => 'nullable|string',
            'position_amt'  => 'nullable|numeric',
            'entry_price'   => 'nullable|numeric',
            'exit_price'    => 'nullable|numeric',
            'realized_pnl'  => 'nullable|numeric',
            'side'          => 'nullable|string',
            'order_id'      => 'nullable|string',
            'closed_at'     => 'nullable|string',
            'strategy'      => 'nullable|string',
        ]);

        if (!BybitAccount::where('api_key', $data['api_key'])->exists()) {
            return response()->json(['success' => false, 'message' => 'Unknown api_key'], 404);
        }

        $sideMap = ['BUY' => 1, 'SELL' => 2];
        $sideInt = $sideMap[strtoupper($data['side'] ?? '')] ?? 0;

        $row = BybitPastPosition::create([
            'api_key'       => $data['api_key'],
            'uni_id'        => $data['uni_id'],
            'symbol'        => $data['symbol'],
            'position_side' => strtoupper($data['position_side'] ?? 'LONG'),
            'position_amt'  => $data['position_amt'] ?? 0,
            'entry_price'   => $data['entry_price'] ?? 0,
            'exit_price'    => $data['exit_price'] ?? 0,
            'realized_pnl'  => $data['realized_pnl'] ?? 0,
            'side'          => $sideInt,
            'order_id'      => $data['order_id'] ?? null,
            'closed_at'     => isset($data['closed_at']) ? Carbon::parse($data['closed_at']) : now(),
            'strategy'      => $data['strategy'] ?? null,
        ]);

        return response()->json(['success' => true, 'id' => $row->id]);
    }

    // ─── Shared ─────────────────────────────────────────────────────────────

    public function assets(Request $request)
    {
        $query = Asset::where('enabled', 1);

        if ($request->filled('broker')) {
            $query->where('broker', $request->input('broker'));
        }

        $assets = $query->get([
            'ticker', 'type', 'broker', 'max_increments', 'base_size', 'enabled',
        ]);

        return response()->json(['success' => true, 'assets' => $assets]);
    }

    public function verifiedUsers()
    {
        $verifiedUniIds = AffiliateVerification::where('status', 'approved')
            ->distinct()
            ->pluck('uni_id');

        return response()->json([
            'success'          => true,
            'verified_uni_ids' => $verifiedUniIds,
        ]);
    }
}
