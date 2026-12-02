<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'users.manage', 'settings.manage', 'audit.view',
            'employees.view', 'employees.view_sensitive', 'employees.create', 'employees.update', 'employees.approve_changes',
            'recruitment.view', 'recruitment.manage', 'candidates.view', 'candidates.screen', 'candidates.shortlist', 'candidates.approve_shortlist',
            'onboarding.view', 'onboarding.manage', 'onboarding.send_offer', 'onboarding.approve_offer',
            'leave.view_own', 'leave.request', 'leave.approve_team', 'leave.manage',
            'payroll.view_own', 'payroll.view_all', 'payroll.manage', 'payroll.approve', 'payroll.execute',
            'helpdesk.ask', 'helpdesk.manage', 'knowledge.manage',
            'learning.view_own', 'learning.manage', 'learning.assign',
            'performance.view_own', 'performance.review_team', 'performance.manage_cycle', 'performance.approve',
            'sensitive_cases.submit', 'sensitive_cases.view_assigned', 'sensitive_cases.assign', 'sensitive_cases.manage',
            'integrations.manage', 'agents.configure', 'agents.approve_actions',
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, 'web');
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            'superadmin' => $permissions,
            'hr_admin' => [
                'employees.view', 'employees.view_sensitive', 'employees.create', 'employees.update',
                'recruitment.view', 'recruitment.manage', 'candidates.view', 'candidates.screen', 'candidates.shortlist',
                'onboarding.view', 'onboarding.manage', 'onboarding.send_offer',
                'leave.view_own', 'leave.manage', 'leave.approve_team',
                'helpdesk.ask', 'helpdesk.manage', 'knowledge.manage',
                'learning.view_own', 'learning.manage', 'learning.assign',
                'performance.view_own', 'performance.manage_cycle',
                'sensitive_cases.assign', 'sensitive_cases.manage',
                'audit.view',
            ],
            'recruiter' => [
                'recruitment.view', 'recruitment.manage', 'candidates.view', 'candidates.screen', 'candidates.shortlist', 'candidates.approve_shortlist',
                'onboarding.view',
            ],
            'hiring_manager' => [
                'recruitment.view', 'candidates.view',
                'onboarding.view',
                'performance.view_own', 'performance.review_team',
            ],
            'payroll_officer' => [
                'payroll.view_own', 'payroll.view_all', 'payroll.manage', 'payroll.approve', 'payroll.execute',
                'employees.view',
            ],
            'manager' => [
                'employees.view',
                'leave.view_own', 'leave.request', 'leave.approve_team',
                'learning.view_own', 'learning.assign',
                'performance.view_own', 'performance.review_team', 'performance.approve',
                'helpdesk.ask',
            ],
            'employee' => [
                'leave.view_own', 'leave.request',
                'payroll.view_own',
                'learning.view_own',
                'performance.view_own',
                'helpdesk.ask',
                'sensitive_cases.submit',
            ],
            'learning_coordinator' => [
                'learning.view_own', 'learning.manage', 'learning.assign',
                'employees.view',
            ],
            'case_handler' => [
                'sensitive_cases.view_assigned',
                'employees.view',
            ],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($perms);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Super Admin', 'password' => bcrypt('password')]
        );
        $admin->assignRole('superadmin');
    }
}
