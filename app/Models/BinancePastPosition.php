<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BinancePastPosition extends Model
{
    protected $table = 'binance_pastpositions';

    public $timestamps = false;

    protected $fillable = [
        'api_key',
        'uni_id',
        'symbol',
        'position_side',
        'position_amt',
        'entry_price',
        'exit_price',
        'realized_pnl',
        'side',
        'order_id',
        'closed_at',
        'strategy',
        'created_at',
    ];

    protected $casts = [
        'position_amt' => 'decimal:8',
        'entry_price'  => 'decimal:8',
        'exit_price'   => 'decimal:8',
        'realized_pnl' => 'decimal:8',
        'side'         => 'integer',
        'closed_at'    => 'datetime',
        'created_at'   => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(BinanceAccount::class, 'api_key', 'api_key');
    }
}
