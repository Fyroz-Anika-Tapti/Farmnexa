<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CostCentreExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'cost_centre_id',
        'farm_id',
        'expense_date',
        'expense_type',
        'amount',
        'description',
        'reference_no',
        'recorded_by',
    ];

    protected $casts = [
        'expense_date' => 'date',
    ];

    public function costCentre()
    {
        return $this->belongsTo(CostCentre::class);
    }

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}