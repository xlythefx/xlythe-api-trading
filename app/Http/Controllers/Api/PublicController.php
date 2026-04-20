<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BinanceAccount;
use App\Models\BinancePastPosition;
use App\Models\Signal;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Public signal feed — append-only, newest first.
     */
    public function signals(Request $request)
    {
        $limit = (int) $request->query('limit', 50);
        $limit = max(1, min($limit, 200));

        $signals = Signal::orderByDesc('signal_time')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();

        return response()->json(['data' => $signals]);
    }

    /**
     * Public equity line following the FIRST binance account (lowest id).
     * Builds a cumulative realized-pnl curve from closed positions + the
     * account's initial_deposit baseline.
     */
    public function equity()
    {
        // `binance_accounts` PK is `api_key` (string), not `id`.
        // "First account" = earliest created, active account.
        $account = BinanceAccount::whereNull('deleted_at')
            ->orderBy('created_at')
            ->first();

        if (!$account) {
            return response()->json([
                'account' => null,
                'data'    => [],
            ]);
        }

        $initial = (float) ($account->initial_deposit ?? 0);

        $closed = BinancePastPosition::where('api_key', $account->api_key)
            ->whereNotNull('closed_at')
            ->orderBy('closed_at')
            ->get(['closed_at', 'realized_pnl', 'symbol']);

        $points = [];
        $equity = $initial;

        // Seed point (account creation / initial deposit)
        $points[] = [
            't'      => optional($account->created_at)->toIso8601String(),
            'equity' => round($equity, 8),
            'pnl'    => 0,
            'symbol' => null,
        ];

        foreach ($closed as $p) {
            $equity += (float) $p->realized_pnl;
            $points[] = [
                't'      => optional($p->closed_at)->toIso8601String(),
                'equity' => round($equity, 8),
                'pnl'    => (float) $p->realized_pnl,
                'symbol' => $p->symbol,
            ];
        }

        return response()->json([
            'account' => [
                'api_key'         => $account->api_key,
                'name'            => $account->name,
                'currency_type'   => $account->currency_type,
                'balance'         => $account->balance,
                'initial_deposit' => $account->initial_deposit,
            ],
            'data' => $points,
        ]);
    }

    /**
     * Sample strategy marketplace. Static seed data for now so the public
     * page has something to render; will later be backed by a real table.
     */
    public function strategies()
    {
        $strategies = [
            [
                'id'           => 1,
                'name'         => 'Momentum Scalper',
                'author'       => 'Xlythe',
                'description'  => 'High-frequency scalping strategy targeting BTC and ETH perpetuals during high volatility windows.',
                'tags'         => ['scalping', 'BTC', 'ETH', 'high-freq'],
                'win_rate'     => 68.4,
                'total_trades' => 1247,
                'roi'          => 142.8,
                'subscribers'  => 312,
                'price'        => 49.00,
                'risk'         => 'high',
                'color'        => 'from-primary/20 to-accent/20',
            ],
            [
                'id'           => 2,
                'name'         => 'Swing Rider',
                'author'       => 'AlphaDesk',
                'description'  => 'Swing trading across the top-20 altcoins using EMA crossovers + RSI divergence filters.',
                'tags'         => ['swing', 'alts', 'EMA', 'RSI'],
                'win_rate'     => 61.2,
                'total_trades' => 438,
                'roi'          => 86.5,
                'subscribers'  => 189,
                'price'        => 29.00,
                'risk'         => 'medium',
                'color'        => 'from-blue-500/20 to-cyan-500/20',
            ],
            [
                'id'           => 3,
                'name'         => 'Grid Master',
                'author'       => 'QuantHaus',
                'description'  => 'Market-neutral grid bot that profits from sideways chop on high-volume pairs.',
                'tags'         => ['grid', 'neutral', 'range'],
                'win_rate'     => 74.9,
                'total_trades' => 2891,
                'roi'          => 58.2,
                'subscribers'  => 521,
                'price'        => 19.00,
                'risk'         => 'low',
                'color'        => 'from-emerald-500/20 to-teal-500/20',
            ],
            [
                'id'           => 4,
                'name'         => 'Breakout Hunter',
                'author'       => 'TrendlineLabs',
                'description'  => 'Catches early breakouts above key S/R levels with tight stop-loss management.',
                'tags'         => ['breakout', 'momentum'],
                'win_rate'     => 54.8,
                'total_trades' => 612,
                'roi'          => 104.1,
                'subscribers'  => 244,
                'price'        => 39.00,
                'risk'         => 'high',
                'color'        => 'from-orange-500/20 to-red-500/20',
            ],
            [
                'id'           => 5,
                'name'         => 'DCA Stacker',
                'author'       => 'HodlLab',
                'description'  => 'Dollar-cost averaging with drawdown buy-the-dip rules for long-term accumulation.',
                'tags'         => ['DCA', 'long-term', 'BTC'],
                'win_rate'     => 82.3,
                'total_trades' => 205,
                'roi'          => 47.9,
                'subscribers'  => 1024,
                'price'        => 9.00,
                'risk'         => 'low',
                'color'        => 'from-purple-500/20 to-pink-500/20',
            ],
            [
                'id'           => 6,
                'name'         => 'Funding Arb',
                'author'       => 'NeutralEdge',
                'description'  => 'Delta-neutral funding-rate arbitrage between spot and perpetual futures markets.',
                'tags'         => ['arbitrage', 'funding', 'neutral'],
                'win_rate'     => 91.6,
                'total_trades' => 3310,
                'roi'          => 31.4,
                'subscribers'  => 76,
                'price'        => 99.00,
                'risk'         => 'low',
                'color'        => 'from-yellow-500/20 to-amber-500/20',
            ],
        ];

        return response()->json(['data' => $strategies]);
    }
}
