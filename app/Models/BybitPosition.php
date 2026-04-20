<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BybitPosition extends Model
{
    protected $table = 'bybit_positions';

    public $timestamps = false;

    protected $fillable = [
        'api_key', 'uni_id', 'symbol', 'side', 'position_side',
        'size', 'avg_price', 'mark_price', 'liq_price',
        'unrealised_pnl', 'leverage', 'position_idx', 'created_at',
    ];

    protected $casts = [
        'size'           => 'decimal:8',
        'avg_price'      => 'decimal:8',
        'mark_price'     => 'decimal:8',
        'liq_price'      => 'decimal:8',
        'unrealised_pnl' => 'decimal:8',
        'leverage'       => 'decimal:2',
        'position_idx'   => 'integer',
        'created_at'     => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(BybitAccount::class, 'api_key', 'api_key');
    }
}
