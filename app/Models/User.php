<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'uni_id',
        'referral_code',
        'status',
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uni_id)) {
                $model->uni_id = (string) Str::uuid();
            }
            if (empty($model->referral_code)) {
                $model->referral_code = self::generateReferralCode();
            }
        });
    }

    public static function generateReferralCode($length = 8)
    {
        do {
            $code = strtoupper(Str::random($length));
        } while (self::where('referral_code', $code)->exists());

        return $code;
    }

    public function binanceAccounts()
    {
        return $this->hasMany(BinanceAccount::class, 'uni_id', 'uni_id');
    }

    public function referralsMade()
    {
        return $this->hasMany(Referral::class, 'referrer_uni_id', 'uni_id');
    }

    public function referredBy()
    {
        return $this->hasOne(Referral::class, 'referred_uni_id', 'uni_id');
    }

    public function affiliateVerifications()
    {
        return $this->hasMany(AffiliateVerification::class, 'uni_id', 'uni_id');
    }
}
