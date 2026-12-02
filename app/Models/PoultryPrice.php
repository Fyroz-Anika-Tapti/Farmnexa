<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoultryPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'bird_type',
        'price_date',
        'price_per_kg',
        'price_per_piece',
        'notes',
    ];

    protected $casts = [
        'price_date' => 'date',
    ];

    /**
     * Get latest price for a bird type
     */
    public static function latestFor($birdType)
    {
        return static::where('bird_type', $birdType)
            ->orderBy('price_date', 'desc')
            ->first();
    }
}