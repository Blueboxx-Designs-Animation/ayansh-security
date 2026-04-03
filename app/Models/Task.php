<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'supervisor_id',
        'guard_id',
        'client_id',
        'title',
        'description',
        'status',
        'due_date',
    ];

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function assignedGuard()
    {
        return $this->belongsTo(User::class, 'guard_id');
    }

    public function site()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
