<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CostCentre extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'farm_id',
        'section_id',
        'centre_code',
        'centre_name',
        'centre_type',
        'monthly_budget',
        'responsible_person',
        'budget_period',
        'description',
        'status',
    ];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function expenses()
    {
        return $this->hasMany(CostCentreExpense::class);
    }

    /**
     * Total actual cost (sum of expenses)
     */
    public function getActualCostAttribute()
    {
        return $this->expenses()->sum('amount');
    }

    /**
     * Budget remaining
     */
    public function getBudgetRemainingAttribute()
    {
        return ($this->monthly_budget ?? 0) - $this->actual_cost;
    }

    /**
     * Budget used %
     */
    public function getBudgetUsedPercentAttribute()
    {
        $budget = $this->monthly_budget ?? 0;
        if ($budget <= 0) return 0;
        return min(100, ($this->actual_cost / $budget) * 100);
    }

    /**
     * Department (from section_type)
     */
    public function getDepartmentAttribute()
    {
        return $this->section->section_type ?? 'General';
    }
}