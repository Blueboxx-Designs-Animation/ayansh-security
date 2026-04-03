<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeProfile extends Model
{
    protected $fillable = [
        'user_id',
        'employee_number',
        'post_applied_for',
        'client_id',
        'father_husband_name',
        'mother_name',
        'mother_age',
        'nominee_name',
        'nominee_relation',
        'children_details',
        'dob',
        'blood_group',
        'marital_status',
        'education',
        'total_experience',
        'aadhar_no',
        'pan_card_no',
        'election_card_no',
        'driving_licence_no',
        'height',
        'weight',
        'pf_uan_no',
        'permanent_address',
        'present_address',
        'emergency_contact',
        'work_experience',
    ];

    protected $casts = [
        'children_details' => 'array',
        'work_experience' => 'array',
        'dob' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
