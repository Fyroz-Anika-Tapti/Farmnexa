<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EggSale extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'batch_id',
        'farm_id',
        'cost_centre_id',
        'sale_number',
        'egg_type',
        'sale_date',
        'sale_unit',
        'quantity',
        'unit_price',
        'total_amount',
        'paid_amount',
        'due_amount',
        'customer_name',
        'customer_phone',
        'status',
        'notes',
        'recorded_by',
    ];

    protected $casts = ['sale_date' => 'date'];

    public function batch()
    {
        return $this->belongsTo(PoultryBatch::class, 'batch_id');
    }

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function costCentre()
    {
        return $this->belongsTo(CostCentre::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}