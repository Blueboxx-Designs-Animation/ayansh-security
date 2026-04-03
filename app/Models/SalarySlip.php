<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalarySlip extends Model
{
    protected $fillable = [
        'type',
        'name',
        'design',
        'site',
        'fixed_salary',
        'over_time_days',
        'gross_salary',
        'loan_advance',
        'penalties',
        'uniform',
        'rasan',
        'total_deduction',
        'net_salary',
        'bank_name',
        'account_number',
        'ifsc_code',
    ];}
