<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShedLeaseAgreement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'farm_id', 'owner_name', 'owner_phone', 'owner_address',
        'agreement_date', 'percentage_rate', 'provisional_fixed_cost',
        'total_animals', 'start_date', 'end_date', 'status', 'notes',
    ];

    protected $casts = [
        'agreement_date' => 'date',
        'start_date'     => 'date',
        'end_date'       => 'date',
    ];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function animals()
    {
        return $this->hasMany(ShedLeaseAnimal::class, 'agreement_id');
    }

    public function sales()
    {
        return $this->hasMany(ShedLeaseSale::class, 'agreement_id');
    }

    /**
     * Total Actual Expense (all animals)
     */
    public function getTotalActualExpenseAttribute()
    {
        return $this->animals()
            ->with('expenses')
            ->get()
            ->sum(function ($animal) {
                return $animal->expenses->sum('amount');
            });
    }

    /**
     * Total Sale Amount
     */
    public function getTotalSaleAmountAttribute()
    {
        return $this->sales()->sum('sale_amount');
    }

    /**
     * Total Profit Share (my earnings from profit)
     */
    public function getTotalProfitShareAttribute()
    {
        return $this->sales()->sum('profit_share');
    }

    /**
     * Total Fixed Cost Paid (reimbursement)
     */
    public function getTotalFixedCostPaidAttribute()
    {
        return $this->sales()->sum('fixed_cost_paid');
    }

    /**
     * My Total Earnings
     */
    public function getMyTotalEarningsAttribute()
    {
        return $this->total_profit_share + $this->total_fixed_cost_paid;
    }

    /**
     * Total Owner Share
     */
    public function getTotalOwnerShareAttribute()
    {
        return $this->sales()->sum('owner_share');
    }

    /**
     * Total Paid to Owner
     */
    public function getTotalPaidToOwnerAttribute()
    {
        return $this->sales()->sum('paid_to_owner');
    }

    /**
     * Provisional Alert — Actual > Provisional?
     */
    public function getProvisionalAlertAttribute()
    {
        $actual = $this->total_actual_expense;
        $provisional = $this->provisional_fixed_cost * $this->total_animals;
        return $actual > $provisional;
    }
}