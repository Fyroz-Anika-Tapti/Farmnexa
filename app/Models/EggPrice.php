<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EggPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'egg_type',
        'price_date',
        'rate_per_tray',
        'rate_per_dozen',
        'rate_per_piece',
        'notes',
    ];

    protected $casts = ['price_date' => 'date'];

    public static function latestFor($eggType)
    {
        return static::where('egg_type', $eggType)
            ->orderBy('price_date', 'desc')
            ->first();
    }
}