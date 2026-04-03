<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeDeployment extends Model
{
    protected $fillable = [
        'user_id',
        'client_id',
        'supervisor_id',
        'start_date',
        'end_date',
        'status',
    ];

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
