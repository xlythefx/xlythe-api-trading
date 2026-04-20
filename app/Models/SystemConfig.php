<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemConfig extends Model
{
    use HasFactory;

    protected $table = 'system_config';

    protected $fillable = [
        'telegram_token',
        'telegram_chat_id',
        'authorized_user_id',
        'binance_affiliatelink',
        'mexc_affiliatelink',
        'bybit_affiliate_link',
        'binance_referral_code',
        'mexc_referral_code',
        'bybit_referral_code',
        'binance_webhook',
        'mexc_webhook',
        'bybit_webhook',
        'is_maintenance',
    ];

    protected $casts = [
        'is_maintenance' => 'boolean',
    ];
}
