<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShedLeaseExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'lease_animal_id', 'expense_date', 'expense_type', 'amount',
        'description', 'recorded_by',
    ];

    protected $casts = [
        'expense_date' => 'date',
    ];

    public function animal()
    {
        return $this->belongsTo(ShedLeaseAnimal::class, 'lease_animal_id');
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}