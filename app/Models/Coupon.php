<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'type', 'value', 'min_order_amount',
        'starts_at', 'expires_at', 'usage_limit',
        'used_count', 'status'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'status' => 'boolean',
    ];

    public function isValid()
    {
        if (!$this->status)
            return false;
        if ($this->starts_at && $this->starts_at->isFuture())
            return false;
        if ($this->expires_at && $this->expires_at->isPast())
            return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit)
            return false;
        return true;
    }
}
