<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BinancePosition extends Model
{
    protected $table = 'binance_positions';

    public $timestamps = false;

    protected $fillable = [
        'api_key',
        'uni_id',
        'symbol',
        'position_side',
        'position_amt',
        'entry_price',
        'mark_price',
        'unrealized_profit',
        'notional',
        'initial_margin',
        'maint_margin',
        'isolated_margin',
        'isolated_wallet',
        'update_time',
        'created_at',
    ];

    protected $casts = [
        'position_amt'      => 'decimal:8',
        'entry_price'       => 'decimal:8',
        'mark_price'        => 'decimal:8',
        'unrealized_profit' => 'decimal:8',
        'notional'          => 'decimal:8',
        'initial_margin'    => 'decimal:8',
        'maint_margin'      => 'decimal:8',
        'isolated_margin'   => 'decimal:8',
        'isolated_wallet'   => 'decimal:8',
        'update_time'       => 'integer',
        'created_at'        => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(BinanceAccount::class, 'api_key', 'api_key');
    }
}
