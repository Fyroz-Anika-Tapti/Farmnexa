<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShedLeaseAnimal extends Model
{
    use HasFactory;

    protected $fillable = [
        'agreement_id', 'animal_code', 'animal_type', 'estimated_value',
        'sale_price', 'sale_date', 'status', 'notes',
    ];

    protected $casts = [
        'sale_date' => 'date',
    ];

    public function agreement()
    {
        return $this->belongsTo(ShedLeaseAgreement::class, 'agreement_id');
    }

    public function expenses()
    {
        return $this->hasMany(ShedLeaseExpense::class, 'lease_animal_id');
    }

    public function sale()
    {
        return $this->hasOne(ShedLeaseSale::class, 'lease_animal_id');
    }

    /**
     * Total Actual Expense
     */
    public function getTotalExpenseAttribute()
    {
        return $this->expenses()->sum('amount');
    }

    /**
     * Provisional comparison — actual > provisional?
     */
    public function getProvisionalAlertAttribute()
    {
        $actual = $this->total_expense;
        $provisional = $this->agreement->provisional_fixed_cost ?? 0;
        return $actual > $provisional;
    }
}