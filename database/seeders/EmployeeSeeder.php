<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use App\Models\EmployeeDeployment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'role' => User::ROLE_SUPER_ADMIN,
                'phone' => '9991112223',
                'designation' => 'System Owner',
                'bank_name' => 'HDFC Bank',
                'account_number' => '501000111222',
                'ifsc_code' => 'HDFC0001234',
                'salary' => 150000.00,
                'joining_date' => '2023-01-01',
                'status' => 'Active',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role' => User::ROLE_ADMIN,
                'phone' => '9998887776',
                'designation' => 'Operations Manager',
                'bank_name' => 'HDFC Bank',
                'account_number' => '501002345678',
                'ifsc_code' => 'HDFC0001234',
                'salary' => 95000.00,
                'joining_date' => '2023-01-15',
                'status' => 'Active',
            ]
        );

        User::updateOrCreate(
            ['email' => 'hr@example.com'],
            [
                'name' => 'HR Manager',
                'password' => bcrypt('password'),
                'role' => User::ROLE_HR,
                'phone' => '9123456789',
                'designation' => 'HR Manager',
                'bank_name' => 'ICICI Bank',
                'account_number' => '001122334455',
                'ifsc_code' => 'ICIC0005678',
                'salary' => 60000.00,
                'joining_date' => '2023-05-20',
                'status' => 'Active',
            ]
        );

        User::updateOrCreate(
            ['email' => 'client@example.com'],
            [
                'name' => 'Elite Clients Ltd',
                'password' => bcrypt('password'),
                'role' => User::ROLE_CLIENT,
                'phone' => '9000111222',
                'designation' => 'Platinum Client',
                'bank_name' => 'SBI Bank',
                'account_number' => '30999888777',
                'ifsc_code' => 'SBIN0001234',
                'salary' => 0,
                'joining_date' => '2024-02-01',
                'status' => 'Active',
            ]
        );

        $officialEmployees = [
            ['name' => 'Amit Sharma', 'email' => 'amit@example.com', 'role' => User::ROLE_SUPERVISOR, 'desig' => 'Site Supervisor'],
            ['name' => 'Vikas Kumar', 'email' => 'vikas@example.com', 'role' => User::ROLE_GUARD, 'desig' => 'Security Guard'],
            ['name' => 'Rahul Verma', 'email' => 'rahul@example.com', 'role' => User::ROLE_GUARD, 'desig' => 'Security Guard'],
            ['name' => 'Suresh Raina', 'email' => 'suresh@example.com', 'role' => User::ROLE_ACCOUNTS, 'desig' => 'Finance Manager'],
            ['name' => 'Anita Desai', 'email' => 'anita@example.com', 'role' => User::ROLE_SUPERVISOR, 'desig' => 'Field Supervisor'],
        ];

        foreach ($officialEmployees as $emp) {
            $user = User::updateOrCreate(
                ['email' => $emp['email']],
                [
                    'name' => $emp['name'],
                    'password' => bcrypt('password'),
                    'role' => $emp['role'],
                    'phone' => '9' . rand(100000000, 999999999),
                    'designation' => $emp['desig'],
                    'bank_name' => 'SBI Bank',
                    'account_number' => '30987' . rand(100000, 999999),
                    'ifsc_code' => 'SBIN0001234',
                    'salary' => rand(15000, 35000),
                    'joining_date' => '2024-01-10',
                    'status' => 'Active',
                ]
            );
        }

        // Seed some Clients (Sites)
        $sites = [
            ['name' => 'City Mall', 'email' => 'mall@city.com', 'address' => 'Mall Road, City Center'],
            ['name' => 'Tech Park', 'email' => 'park@tech.com', 'address' => 'IT Zone, Phase 1'],
        ];

        foreach ($sites as $siteData) {
            Client::updateOrCreate(['email' => $siteData['email']], $siteData + ['status' => 'Active', 'phone' => '8887776665']);
        }

        // Deploy Guards to Sites with Supervisors
        $supervisor = User::where('email', 'amit@example.com')->first();
        $guards = User::where('role', User::ROLE_GUARD)->get();
        $mall = Client::where('name', 'City Mall')->first();
        $techPark = Client::where('name', 'Tech Park')->first();

        if ($supervisor && $mall && $techPark && $guards->count() >= 2) {
            EmployeeDeployment::updateOrCreate(
                ['user_id' => $guards[0]->id, 'client_id' => $mall->id],
                ['supervisor_id' => $supervisor->id, 'start_date' => now(), 'status' => 'Active']
            );
            EmployeeDeployment::updateOrCreate(
                ['user_id' => $guards[1]->id, 'client_id' => $techPark->id],
                ['supervisor_id' => $supervisor->id, 'start_date' => now(), 'status' => 'Active']
            );
        }
    }
}
