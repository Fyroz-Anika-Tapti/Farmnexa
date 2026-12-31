<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesInvoiceStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'sales_invoice_status_history';

    protected $fillable = [
        'sales_invoice_id',
        'status',
        'notes',
        'created_by',
    ];

    public function invoice()
    {
        return $this->belongsTo(SalesInvoice::class, 'sales_invoice_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
