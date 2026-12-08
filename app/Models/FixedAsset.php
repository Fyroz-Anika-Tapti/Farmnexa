<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class FixedAsset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'farm_id', 'cost_centre_id', 'asset_code', 'asset_name',
        'asset_type', 'purchase_date', 'purchase_cost', 'salvage_value',
        'useful_life_years', 'depreciation_rate', 'current_value',
        'description', 'status',
    ];

    protected $casts = [
        'purchase_date' => 'date',
    ];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function costCentre()
    {
        return $this->belongsTo(CostCentre::class);
    }

    /**
     * Annual depreciation (straight line)
     */
    public function getAnnualDepreciationAttribute()
    {
        if ($this->useful_life_years <= 0) return 0;
        return ($this->purchase_cost - $this->salvage_value) / $this->useful_life_years;
    }

    /**
     * Age in years
     */
    public function getAgeInYearsAttribute()
    {
        return Carbon::parse($this->purchase_date)->diffInYears(now());
    }

    /**
     * Accumulated depreciation
     */
    public function getAccumulatedDepreciationAttribute()
    {
        $age = $this->age_in_years;
        $annual = $this->annual_depreciation;
        $maxDepreciable = $this->purchase_cost - $this->salvage_value;
        return min($annual * $age, $maxDepreciable);
    }

    /**
     * Current value (auto-calculated)
     */
    public function getCalculatedCurrentValueAttribute()
    {
        return $this->purchase_cost - $this->accumulated_depreciation;
    }
}