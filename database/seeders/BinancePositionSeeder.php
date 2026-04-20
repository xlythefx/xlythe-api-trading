<?php

namespace Database\Seeders;

use App\Models\BinanceAccount;
use App\Models\BinancePosition;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BinancePositionSeeder extends Seeder
{
    public function run()
    {
        $accounts = [
            [
                'user' => [
                    'name' => 'Demo Trader Alpha',
                    'email' => 'demo.trader.alpha@example.com',
                    'password' => Hash::make('password123'),
                    'status' => 'active',
                ],
                'account' => [
                    'api_key' => 'seed-api-key-alpha',
                    'secret_key' => 'seed-secret-alpha',
                    'name' => 'Alpha Futures',
                    'balance' => 15420.55000000,
                    'initial_deposit' => 10000.00000000,
                    'currency_type' => 'USDT',
                    'demo' => 1,
                    'enabled' => 1,
                ],
                'positions' => [
                    [
                        'symbol' => 'BTCUSDT',
                        'position_side' => 'LONG',
                        'position_amt' => 0.18500000,
                        'entry_price' => 68250.50000000,
                        'mark_price' => 68980.25000000,
                        'unrealized_profit' => 135.00375000,
                        'notional' => 12761.34625000,
                        'initial_margin' => 1276.13462500,
                        'maint_margin' => 95.71009688,
                        'isolated_margin' => 1400.00000000,
                        'isolated_wallet' => 1525.50000000,
                        'update_time' => 1713336000000,
                    ],
                    [
                        'symbol' => 'ETHUSDT',
                        'position_side' => 'LONG',
                        'position_amt' => 2.40000000,
                        'entry_price' => 3310.15000000,
                        'mark_price' => 3366.80000000,
                        'unrealized_profit' => 135.96000000,
                        'notional' => 8080.32000000,
                        'initial_margin' => 808.03200000,
                        'maint_margin' => 60.60240000,
                        'isolated_margin' => 900.00000000,
                        'isolated_wallet' => 1025.00000000,
                        'update_time' => 1713336060000,
                    ],
                    [
                        'symbol' => 'SOLUSDT',
                        'position_side' => 'SHORT',
                        'position_amt' => -58.00000000,
                        'entry_price' => 171.40000000,
                        'mark_price' => 168.95000000,
                        'unrealized_profit' => 142.10000000,
                        'notional' => -9799.10000000,
                        'initial_margin' => 979.91000000,
                        'maint_margin' => 73.49325000,
                        'isolated_margin' => 1100.00000000,
                        'isolated_wallet' => 1198.00000000,
                        'update_time' => 1713336120000,
                    ],
                    [
                        'symbol' => 'XRPUSDT',
                        'position_side' => 'LONG',
                        'position_amt' => 6200.00000000,
                        'entry_price' => 0.59800000,
                        'mark_price' => 0.61250000,
                        'unrealized_profit' => 89.90000000,
                        'notional' => 3797.50000000,
                        'initial_margin' => 379.75000000,
                        'maint_margin' => 28.48125000,
                        'isolated_margin' => 450.00000000,
                        'isolated_wallet' => 520.00000000,
                        'update_time' => 1713336180000,
                    ],
                ],
            ],
            [
                'user' => [
                    'name' => 'Demo Trader Beta',
                    'email' => 'demo.trader.beta@example.com',
                    'password' => Hash::make('password123'),
                    'status' => 'active',
                ],
                'account' => [
                    'api_key' => 'seed-api-key-beta',
                    'secret_key' => 'seed-secret-beta',
                    'name' => 'Beta Futures',
                    'balance' => 8925.12000000,
                    'initial_deposit' => 7500.00000000,
                    'currency_type' => 'USDT',
                    'demo' => 1,
                    'enabled' => 1,
                ],
                'positions' => [
                    [
                        'symbol' => 'BNBUSDT',
                        'position_side' => 'LONG',
                        'position_amt' => 14.00000000,
                        'entry_price' => 575.20000000,
                        'mark_price' => 581.30000000,
                        'unrealized_profit' => 85.40000000,
                        'notional' => 8138.20000000,
                        'initial_margin' => 813.82000000,
                        'maint_margin' => 61.03650000,
                        'isolated_margin' => 900.00000000,
                        'isolated_wallet' => 955.00000000,
                        'update_time' => 1713336240000,
                    ],
                    [
                        'symbol' => 'ADAUSDT',
                        'position_side' => 'SHORT',
                        'position_amt' => -8900.00000000,
                        'entry_price' => 0.71200000,
                        'mark_price' => 0.69850000,
                        'unrealized_profit' => 120.15000000,
                        'notional' => -6216.65000000,
                        'initial_margin' => 621.66500000,
                        'maint_margin' => 46.62487500,
                        'isolated_margin' => 710.00000000,
                        'isolated_wallet' => 806.50000000,
                        'update_time' => 1713336300000,
                    ],
                    [
                        'symbol' => 'DOGEUSDT',
                        'position_side' => 'LONG',
                        'position_amt' => 18500.00000000,
                        'entry_price' => 0.18240000,
                        'mark_price' => 0.18860000,
                        'unrealized_profit' => 114.70000000,
                        'notional' => 3489.10000000,
                        'initial_margin' => 348.91000000,
                        'maint_margin' => 26.16825000,
                        'isolated_margin' => 410.00000000,
                        'isolated_wallet' => 495.75000000,
                        'update_time' => 1713336360000,
                    ],
                    [
                        'symbol' => 'LINKUSDT',
                        'position_side' => 'SHORT',
                        'position_amt' => -260.00000000,
                        'entry_price' => 18.94000000,
                        'mark_price' => 18.21000000,
                        'unrealized_profit' => 189.80000000,
                        'notional' => -4734.60000000,
                        'initial_margin' => 473.46000000,
                        'maint_margin' => 35.50950000,
                        'isolated_margin' => 540.00000000,
                        'isolated_wallet' => 692.25000000,
                        'update_time' => 1713336420000,
                    ],
                ],
            ],
        ];

        foreach ($accounts as $seed) {
            $user = User::firstOrCreate(
                ['email' => $seed['user']['email']],
                $seed['user']
            );

            $account = BinanceAccount::updateOrCreate(
                ['api_key' => $seed['account']['api_key']],
                array_merge($seed['account'], ['uni_id' => $user->uni_id])
            );

            BinancePosition::where('api_key', $account->api_key)->delete();

            foreach ($seed['positions'] as $position) {
                BinancePosition::create(array_merge($position, [
                    'api_key' => $account->api_key,
                    'uni_id' => $user->uni_id,
                ]));
            }
        }
    }
}
