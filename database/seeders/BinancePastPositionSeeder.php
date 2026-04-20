<?php

namespace Database\Seeders;

use App\Models\BinanceAccount;
use App\Models\BinancePastPosition;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BinancePastPositionSeeder extends Seeder
{
    public function run()
    {
        $datasets = [
            'seed-api-key-alpha' => [
                [
                    'symbol' => 'BTCUSDT',
                    'position_side' => 'LONG',
                    'position_amt' => 0.12000000,
                    'entry_price' => 66410.00000000,
                    'exit_price' => 67620.50000000,
                    'realized_pnl' => 145.26000000,
                    'side' => 2,
                    'order_id' => 'alpha-btc-001',
                    'closed_at' => Carbon::parse('2026-04-10 09:15:00'),
                    'strategy' => 'breakout',
                ],
                [
                    'symbol' => 'ETHUSDT',
                    'position_side' => 'SHORT',
                    'position_amt' => 1.80000000,
                    'entry_price' => 3425.00000000,
                    'exit_price' => 3358.40000000,
                    'realized_pnl' => 119.88000000,
                    'side' => 1,
                    'order_id' => 'alpha-eth-002',
                    'closed_at' => Carbon::parse('2026-04-10 16:40:00'),
                    'strategy' => 'mean_reversion',
                ],
                [
                    'symbol' => 'SOLUSDT',
                    'position_side' => 'LONG',
                    'position_amt' => 42.00000000,
                    'entry_price' => 162.80000000,
                    'exit_price' => 169.30000000,
                    'realized_pnl' => 273.00000000,
                    'side' => 2,
                    'order_id' => 'alpha-sol-003',
                    'closed_at' => Carbon::parse('2026-04-11 11:05:00'),
                    'strategy' => 'momentum',
                ],
                [
                    'symbol' => 'XRPUSDT',
                    'position_side' => 'LONG',
                    'position_amt' => 5400.00000000,
                    'entry_price' => 0.58400000,
                    'exit_price' => 0.57100000,
                    'realized_pnl' => -70.20000000,
                    'side' => 2,
                    'order_id' => 'alpha-xrp-004',
                    'closed_at' => Carbon::parse('2026-04-12 14:20:00'),
                    'strategy' => 'scalp',
                ],
                [
                    'symbol' => 'AVAXUSDT',
                    'position_side' => 'SHORT',
                    'position_amt' => 190.00000000,
                    'entry_price' => 39.40000000,
                    'exit_price' => 37.85000000,
                    'realized_pnl' => 294.50000000,
                    'side' => 1,
                    'order_id' => 'alpha-avax-005',
                    'closed_at' => Carbon::parse('2026-04-13 08:35:00'),
                    'strategy' => 'trend_follow',
                ],
                [
                    'symbol' => 'DOGEUSDT',
                    'position_side' => 'LONG',
                    'position_amt' => 21000.00000000,
                    'entry_price' => 0.17650000,
                    'exit_price' => 0.18180000,
                    'realized_pnl' => 111.30000000,
                    'side' => 2,
                    'order_id' => 'alpha-doge-006',
                    'closed_at' => Carbon::parse('2026-04-14 21:45:00'),
                    'strategy' => 'range_break',
                ],
            ],
            'seed-api-key-beta' => [
                [
                    'symbol' => 'BNBUSDT',
                    'position_side' => 'LONG',
                    'position_amt' => 8.00000000,
                    'entry_price' => 548.00000000,
                    'exit_price' => 562.60000000,
                    'realized_pnl' => 116.80000000,
                    'side' => 2,
                    'order_id' => 'beta-bnb-001',
                    'closed_at' => Carbon::parse('2026-04-10 10:10:00'),
                    'strategy' => 'breakout',
                ],
                [
                    'symbol' => 'ADAUSDT',
                    'position_side' => 'SHORT',
                    'position_amt' => 7400.00000000,
                    'entry_price' => 0.73400000,
                    'exit_price' => 0.70100000,
                    'realized_pnl' => 244.20000000,
                    'side' => 1,
                    'order_id' => 'beta-ada-002',
                    'closed_at' => Carbon::parse('2026-04-11 07:50:00'),
                    'strategy' => 'momentum',
                ],
                [
                    'symbol' => 'LINKUSDT',
                    'position_side' => 'SHORT',
                    'position_amt' => 180.00000000,
                    'entry_price' => 19.50000000,
                    'exit_price' => 18.76000000,
                    'realized_pnl' => 133.20000000,
                    'side' => 1,
                    'order_id' => 'beta-link-003',
                    'closed_at' => Carbon::parse('2026-04-12 18:15:00'),
                    'strategy' => 'mean_reversion',
                ],
                [
                    'symbol' => 'DOGEUSDT',
                    'position_side' => 'LONG',
                    'position_amt' => 16000.00000000,
                    'entry_price' => 0.17120000,
                    'exit_price' => 0.16810000,
                    'realized_pnl' => -49.60000000,
                    'side' => 2,
                    'order_id' => 'beta-doge-004',
                    'closed_at' => Carbon::parse('2026-04-13 13:25:00'),
                    'strategy' => 'scalp',
                ],
                [
                    'symbol' => 'ARBUSDT',
                    'position_side' => 'LONG',
                    'position_amt' => 3200.00000000,
                    'entry_price' => 1.08200000,
                    'exit_price' => 1.11950000,
                    'realized_pnl' => 120.00000000,
                    'side' => 2,
                    'order_id' => 'beta-arb-005',
                    'closed_at' => Carbon::parse('2026-04-14 12:55:00'),
                    'strategy' => 'trend_follow',
                ],
                [
                    'symbol' => 'ATOMUSDT',
                    'position_side' => 'SHORT',
                    'position_amt' => 410.00000000,
                    'entry_price' => 8.94000000,
                    'exit_price' => 8.62000000,
                    'realized_pnl' => 131.20000000,
                    'side' => 1,
                    'order_id' => 'beta-atom-006',
                    'closed_at' => Carbon::parse('2026-04-15 17:05:00'),
                    'strategy' => 'range_break',
                ],
            ],
        ];

        foreach ($datasets as $apiKey => $rows) {
            $account = BinanceAccount::where('api_key', $apiKey)->first();

            if (! $account) {
                continue;
            }

            BinancePastPosition::where('api_key', $apiKey)->delete();

            foreach ($rows as $row) {
                BinancePastPosition::create(array_merge($row, [
                    'api_key' => $apiKey,
                    'uni_id' => $account->uni_id,
                ]));
            }
        }
    }
}
