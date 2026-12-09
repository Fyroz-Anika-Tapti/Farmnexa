<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShedLeaseSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'agreement_id', 'lease_animal_id', 'sale_date', 'sale_amount',
        'percentage_rate', 'actual_expense', 'profit_share',
        'fixed_cost_paid', 'owner_share', 'paid_to_owner', 'status', 'notes',
    ];

    protected $casts = [
        'sale_date' => 'date',
    ];

    public function agreement()
    {
        return $this->belongsTo(ShedLeaseAgreement::class, 'agreement_id');
    }

    public function animal()
    {
        return $this->belongsTo(ShedLeaseAnimal::class, 'lease_animal_id');
    }

    /**
     * Calculate everything before save
     */
    public static function calculate($saleAmount, $percentageRate, $actualExpense)
    {
        $profitShare = $saleAmount * ($percentageRate / 100);
        $ownerShare  = $saleAmount - $profitShare;
        $fixedCostPaid = $actualExpense;

        return [
            'profit_share'    => $profitShare,
            'owner_share'     => $ownerShare,
            'fixed_cost_paid' => $fixedCostPaid,
        ];
    }
}