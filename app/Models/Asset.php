<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $table = 'assets';

    protected $fillable = [
        'ticker',
        'type',
        'broker',
        'max_increments',
        'base_size',
        'enabled',
    ];

    protected $casts = [
        'base_size'      => 'decimal:8',
        'max_increments' => 'integer',
        'enabled'        => 'integer',
    ];
}
