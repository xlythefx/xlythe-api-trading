<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BinanceAccount extends Model
{
    protected $table = 'binance_accounts';
    protected $primaryKey = 'api_key';
    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'api_key',
        'uni_id',
        'secret_key',
        'name',
        'balance',
        'initial_deposit',
        'currency_type',
        'created_at',
        'deleted_at',
        'demo',
        'enabled',
    ];

    protected $casts = [
        'balance'         => 'decimal:8',
        'initial_deposit' => 'decimal:8',
        'demo'            => 'integer',
        'enabled'         => 'integer',
        'created_at'      => 'datetime',
        'deleted_at'      => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'uni_id', 'uni_id');
    }

    public function positions()
    {
        return $this->hasMany(BinancePosition::class, 'api_key', 'api_key');
    }

    public function pastPositions()
    {
        return $this->hasMany(BinancePastPosition::class, 'api_key', 'api_key');
    }

    public function transactions()
    {
        return $this->hasMany(BinanceTransaction::class, 'api_key', 'api_key');
    }
}
