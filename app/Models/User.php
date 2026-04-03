<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Role Constants
     */
    const ROLE_SUPER_ADMIN = 'Super Admin';
    const ROLE_ADMIN = 'Admin';
    const ROLE_HR = 'HR Manager';
    const ROLE_SUPERVISOR = 'Supervisor';
    const ROLE_GUARD = 'Security Guard';
    const ROLE_ACCOUNTS = 'Accounts';
    const ROLE_CLIENT = 'Client';

    /**
     * Role Helper Methods
     */
    public function isSuperAdmin() { return $this->role === self::ROLE_SUPER_ADMIN; }
    public function isAdmin() { return $this->role === self::ROLE_ADMIN || $this->role === self::ROLE_SUPER_ADMIN; }
    public function isHR() { return $this->role === self::ROLE_HR; }
    public function isSupervisor() { return $this->role === self::ROLE_SUPERVISOR; }
    public function isGuard() { return $this->role === self::ROLE_GUARD; }
    public function isAccounts() { return $this->role === self::ROLE_ACCOUNTS; }
    public function isClient() { return $this->role === self::ROLE_CLIENT; }

    /**
     * Permission Check Helper
     */
    public function hasPermission($module)
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $role = Role::where('name', $this->role)->first();
        return $role ? $role->hasPermission($module) : false;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'designation',
        'bank_name',
        'account_number',
        'ifsc_code',
        'salary',
        'joining_date',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function supervisedDeployments()
    {
        return $this->hasMany(EmployeeDeployment::class, 'supervisor_id');
    }

    public function tasksAssigned()
    {
        return $this->hasMany(Task::class, 'supervisor_id');
    }

    public function tasksReceived()
    {
        return $this->hasMany(Task::class, 'guard_id');
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    public function dailyReports()
    {
        return $this->hasMany(DailyReport::class, 'supervisor_id');
    }


    public function deployments()
    {
        return $this->hasMany(EmployeeDeployment::class, 'user_id');
    }

    public function deductions()
    {
        return $this->hasMany(Deduction::class);
    }

    public function profile()
    {
        return $this->hasOne(EmployeeProfile::class);
    }
}
