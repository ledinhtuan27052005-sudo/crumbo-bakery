<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'max_discount_amount',
        'min_order_amount',
        'usage_limit',
        'used_count',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date'   => 'datetime',
    ];

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function getPerUserLimitAttribute(): int
    {
        return 1;
    }

    public function hasUserUsed(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        return $this->usages()->where('user_id', $userId)->exists();
    }

    public function isValid(float $subtotal = 0): bool
    {
        if ($this->status !== 'active') {
            return false;
        }
        $now = now();
        if ($this->start_date && $now->lt($this->start_date)) {
            return false;
        }
        if ($this->end_date && $now->gt($this->end_date)) {
            return false;
        }
        if ($this->used_count >= $this->usage_limit) {
            return false;
        }
        if ($subtotal > 0 && $subtotal < (float) $this->min_order_amount) {
            return false;
        }
        return true;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if (!$this->isValid($subtotal)) {
            return 0.0;
        }
        if ($this->discount_type === 'percent') {
            $discount = round($subtotal * ((float) $this->discount_value / 100));
            if (!is_null($this->max_discount_amount) && $discount > (float) $this->max_discount_amount) {
                $discount = (float) $this->max_discount_amount;
            }
            return min($discount, $subtotal);
        }
        return min((float) $this->discount_value, $subtotal);
    }
}
