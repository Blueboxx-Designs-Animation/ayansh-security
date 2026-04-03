<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = [
        'user_id',
        'client_id',
        'title',
        'description',
        'type',
        'priority',
        'photos',
    ];

    protected $casts = [
        'photos' => 'array',
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function site()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
