<?php

namespace Database\Seeders;

use App\Models\SystemConfig;
use Illuminate\Database\Seeder;

class SystemConfigSeeder extends Seeder
{
    public function run()
    {
        SystemConfig::updateOrCreate(
            ['id' => 1],
            [
                'telegram_token' => '0000000000:AAFakeSampleToken_ReplaceWithRealBotToken',
                'telegram_chat_id' => '123456789',
                'authorized_user_id' => '123456789',
                'binance_affiliatelink' => 'https://www.binance.com/en/register?ref=SAMPLEBIN',
                'mexc_affiliatelink' => 'https://www.mexc.com/register?inviteCode=SAMPLEMEXC',
                'bybit_affiliate_link' => 'https://www.bybit.com/register?affiliate_id=SAMPLEBYBIT',
                'binance_referral_code' => 'SAMPLEBIN',
                'mexc_referral_code' => 'SAMPLEMEXC',
                'bybit_referral_code' => 'SAMPLEBYBIT',
                'binance_webhook' => 'https://example.com/hooks/binance/sample',
                'mexc_webhook' => 'https://example.com/hooks/mexc/sample',
                'bybit_webhook' => 'https://example.com/hooks/bybit/sample',
                'is_maintenance' => false,
            ]
        );
    }
}
