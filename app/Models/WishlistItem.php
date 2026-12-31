<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WishlistItem extends Model
{
    protected $fillable = [
        'user_id',
        'customer_id',
        'product_id',
        'name',
        'category',
        'price',
        'stock',
        'unit',
        'image',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'stock' => 'float',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
