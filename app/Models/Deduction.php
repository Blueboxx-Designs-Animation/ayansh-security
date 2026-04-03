<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deduction extends Model
{
    protected $fillable = [
        'user_id',
        'father_name',
        'type',
        'uniform_items',
        'amount',
        'date',
        'description',
        'unit',
        'payment_mode',
        'online_id_type',
        'online_id_value',
    ];

    protected $casts = [
        'type' => 'array',
        'uniform_items' => 'array',
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
