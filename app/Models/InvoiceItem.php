<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'service_name',
        'sac',
        'duty_oum',
        'qty_number',
        'rate',
        'amount',
        'service_charge',
        'taxable_value',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
