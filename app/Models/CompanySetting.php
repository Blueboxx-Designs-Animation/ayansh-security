<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name',
        'address',
        'email',
        'phone',
        'gstin',
        'pan',
        'msme_no',
        'bank_name',
        'account_no',
        'ifsc_code',
        'branch_name',
        'logo_path',
        'signature_path',
    ];
}
