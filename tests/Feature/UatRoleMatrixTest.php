<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UatRoleMatrixTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_employee_access_is_limited_to_own_modules(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get(route('leave-requests.index'))->assertOk();
        $this->actingAs($user)->get(route('helpdesk.conversations.index'))->assertOk();
        $this->actingAs($user)->get(route('sensitive-cases.index'))->assertOk();
        $this->actingAs($user)->get(route('users.index'))->assertForbidden();
        $this->actingAs($user)->get(route('audit-logs.index'))->assertForbidden();
    }

    public function test_recruiter_can_access_recruitment_but_not_platform_settings(): void
    {
        $user = User::factory()->create();
        $user->assignRole('recruiter');

        $this->actingAs($user)->get(route('job-requisitions.index'))->assertOk();
        $this->actingAs($user)->get(route('candidates.index'))->assertOk();
        $this->actingAs($user)->get(route('users.index'))->assertForbidden();
        $this->actingAs($user)->get(route('integrations.index'))->assertForbidden();
    }

    public function test_hr_admin_can_manage_knowledge_and_onboarding(): void
    {
        $user = User::factory()->create();
        $user->assignRole('hr_admin');

        $this->actingAs($user)->get(route('onboarding-cases.index'))->assertOk();
        $this->actingAs($user)->get(route('knowledge-documents.index'))->assertOk();
        $this->actingAs($user)->get(route('leave-requests.index'))->assertOk();
        $this->actingAs($user)->get(route('users.index'))->assertForbidden();
    }

    public function test_superadmin_can_access_platform_modules(): void
    {
        $user = User::factory()->create();
        $user->assignRole('superadmin');

        $this->actingAs($user)->get(route('users.index'))->assertOk();
        $this->actingAs($user)->get(route('integrations.index'))->assertOk();
        $this->actingAs($user)->get(route('audit-logs.index'))->assertOk();
        $this->actingAs($user)->get(route('monitoring.index'))->assertOk();
    }
}
