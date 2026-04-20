<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MexcPosition extends Model
{
    protected $table = 'mexc_positions';

    public $timestamps = false;

    protected $fillable = [
        'api_key', 'uni_id', 'symbol', 'position_id', 'position_type', 'open_type',
        'hold_vol', 'hold_avg_price', 'open_avg_price', 'liquidate_price',
        'im', 'oim', 'unrealized', 'realised', 'hold_fee',
        'leverage', 'margin_ratio', 'update_time', 'created_at',
    ];

    protected $casts = [
        'position_id'     => 'integer',
        'position_type'   => 'integer',
        'open_type'       => 'integer',
        'hold_vol'        => 'decimal:8',
        'hold_avg_price'  => 'decimal:8',
        'open_avg_price'  => 'decimal:8',
        'liquidate_price' => 'decimal:8',
        'im'              => 'decimal:8',
        'oim'             => 'decimal:8',
        'unrealized'      => 'decimal:8',
        'realised'        => 'decimal:8',
        'hold_fee'        => 'decimal:8',
        'leverage'        => 'integer',
        'margin_ratio'    => 'decimal:8',
        'update_time'     => 'integer',
        'created_at'      => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(MexcAccount::class, 'api_key', 'api_key');
    }
}
