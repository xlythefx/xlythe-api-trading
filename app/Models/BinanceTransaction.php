<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BinanceTransaction extends Model
{
    protected $table = 'binance_transactions';

    public $timestamps = false;

    protected $fillable = [
        'api_key',
        'uni_id',
        'type',
        'amount',
        'balance_after',
        'tran_id',
        'currency',
        'transaction_time',
        'info',
        'created_at',
    ];

    protected $casts = [
        'amount'           => 'decimal:8',
        'balance_after'    => 'decimal:8',
        'transaction_time' => 'integer',
        'created_at'       => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(BinanceAccount::class, 'api_key', 'api_key');
    }
}
