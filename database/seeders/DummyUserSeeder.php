<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class DummyUserSeeder extends Seeder
{
    private const USERS = [
        ['email' => 'admin@example.com', 'name' => 'Super Admin', 'role' => 'superadmin', 'employee' => false],
        ['email' => 'hr@example.com', 'name' => 'HR Admin', 'role' => 'hr_admin', 'employee' => true],
        ['email' => 'recruiter@example.com', 'name' => 'Recruiter', 'role' => 'recruiter', 'employee' => true],
        ['email' => 'hiring@example.com', 'name' => 'Hiring Manager', 'role' => 'hiring_manager', 'employee' => true],
        ['email' => 'payroll@example.com', 'name' => 'Payroll Officer', 'role' => 'payroll_officer', 'employee' => true],
        ['email' => 'manager@example.com', 'name' => 'Manager', 'role' => 'manager', 'employee' => true],
        ['email' => 'employee@example.com', 'name' => 'Employee', 'role' => 'employee', 'employee' => true],
        ['email' => 'learning@example.com', 'name' => 'Learning Coordinator', 'role' => 'learning_coordinator', 'employee' => true],
        ['email' => 'case@example.com', 'name' => 'Case Handler', 'role' => 'case_handler', 'employee' => true],
    ];

    public function run(): void
    {
        foreach (self::USERS as $index => $item) {
            $user = User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => bcrypt('password'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );
            $user->update(['email_verified_at' => now(), 'is_active' => true]);
            $user->syncRoles([$item['role']]);

            if ($item['employee']) {
                Employee::firstOrCreate(
                    ['email' => $item['email']],
                    [
                        'user_id' => $user->id,
                        'employee_number' => 'DUM-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                        'first_name' => $item['name'],
                        'last_name' => 'Dummy',
                        'employment_status' => 'active',
                        'hire_date' => now(),
                    ]
                );
            }
        }
    }
}
