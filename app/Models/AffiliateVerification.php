<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateVerification extends Model
{
    use HasFactory;

    protected $table = 'affiliate_verifications';

    protected $fillable = [
        'uni_id',
        'exchange',
        'exchange_uid',
        'screenshot_path',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'uni_id', 'uni_id');
    }
}
