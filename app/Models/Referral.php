<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    use HasFactory;

    protected $table = 'referrals';

    public $timestamps = false;

    protected $fillable = [
        'referrer_uni_id',
        'referred_uni_id',
        'code',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_uni_id', 'uni_id');
    }

    public function referred()
    {
        return $this->belongsTo(User::class, 'referred_uni_id', 'uni_id');
    }
}
