<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'setting_key',
        'setting_value',
        'description',
    ];

    public static function getValue(string $key, $default = null)
    {
        $row = static::where('setting_key', $key)->first();
        return $row ? $row->setting_value : $default;
    }
}
