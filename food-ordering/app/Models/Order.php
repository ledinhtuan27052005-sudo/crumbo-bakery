<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'user_id',
        'coupon_id',
        'recipient_name',
        'phone',
        'delivery_address',
        'delivery_type',
        'delivery_time',
        'order_note',
        'subtotal',
        'shipping_fee',
        'discount_amount',
        'total_amount',
        'payment_method',
        'payment_status',
        'order_status',
        'cancel_reason',
        'cancelled_by',
    ];

    protected $casts = [
        'delivery_time' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function canCustomerCancel(): bool
    {
        return in_array($this->order_status, ['pending', 'confirmed'], true);
    }

    public function getReceiverNameAttribute(): string
    {
        return (string) $this->recipient_name;
    }

    public function getReceiverPhoneAttribute(): string
    {
        return (string) $this->phone;
    }

    public function getShippingAddressAttribute(): string
    {
        return (string) $this->delivery_address;
    }

    public function getDeliveryTimeTypeAttribute(): string
    {
        return (string) $this->delivery_type;
    }
}
