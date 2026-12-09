<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'food_id',
        'image_path',
        'sort_order',
    ];

    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class);
    }
}
