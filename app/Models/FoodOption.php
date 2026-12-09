<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'food_id',
        'option_group',
        'option_name',
        'extra_price',
        'is_available',
    ];

    protected $casts = [
        'extra_price'  => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class);
    }

    public function getNameAttribute(): string
    {
        return (string) $this->option_name;
    }
}
