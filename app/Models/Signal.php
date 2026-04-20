<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Signal extends Model
{
    protected $table = 'signals';

    public $timestamps = false;

    protected $fillable = [
        'strategy',
        'symbol',
        'event_type',
        'position_side',
        'entry_price',
        'exit_price',
        'position_amt',
        'realized_pnl',
        'pnl_pct',
        'leverage',
        'note',
        'signal_time',
        'created_at',
    ];

    protected $casts = [
        'entry_price'  => 'decimal:8',
        'exit_price'   => 'decimal:8',
        'position_amt' => 'decimal:8',
        'realized_pnl' => 'decimal:8',
        'pnl_pct'      => 'decimal:4',
        'leverage'     => 'decimal:2',
        'signal_time'  => 'datetime',
        'created_at'   => 'datetime',
    ];
}
