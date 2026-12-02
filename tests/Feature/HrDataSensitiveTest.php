<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\EmployeeChangeRequest;
use App\Models\SensitiveCase;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\HR\HrDataService;
use App\Services\HR\SensitiveCaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class HrDataSensitiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_discrepancy_detection_flags_missing_required_field(): void
    {
        Employee::factory()->create(['email' => null, 'phone' => null, 'hire_date' => null]);

        $count = app(HrDataService::class)->detect();

        $this->assertGreaterThan(0, $count);
        $this->assertDatabaseHas('hr_data_discrepancies', ['field' => 'email', 'status' => 'open']);
    }

    public function test_critical_change_is_applied_only_after_approval(): void
    {
        $employee = Employee::factory()->create(['email' => 'old@example.com']);
        $requester = User::factory()->create();
        $approver = User::factory()->create();
        Permission::findOrCreate('employees.approve_changes', 'web');
        $approver->givePermissionTo('employees.approve_changes');
        $request = EmployeeChangeRequest::create([
            'employee_id' => $employee->id,
            'requester_id' => $requester->id,
            'field' => 'email',
            'old_value' => 'old@example.com',
            'new_value' => 'new@example.com',
            'status' => 'pending',
        ]);

        $this->assertSame('old@example.com', $employee->fresh()->email);

        $this->actingAs($approver)
            ->patch(route('hr-data.change-requests.decide', $request), ['status' => 'approved'])
            ->assertSessionHas('status');

        $this->assertSame('new@example.com', $employee->fresh()->email);
        $this->assertSame('approved', $request->fresh()->status);
    }

    public function test_unassigned_user_cannot_view_sensitive_case(): void
    {
        $user = User::factory()->create();
        $case = SensitiveCase::create([
            'code' => 'SC-TEST001',
            'category' => 'konflik',
            'subject' => 'Konflik tim',
            'description' => 'Detail rahasia',
        ]);

        $this->actingAs($user)->get(route('sensitive-cases.show', $case))->assertForbidden();
    }

    public function test_manager_involved_case_is_routed_to_alternate_handler(): void
    {
        $handler = User::factory()->create();
        $handler->assignRole(Role::findOrCreate('case_handler', 'web'));
        $reporter = User::factory()->create();
        $service = new SensitiveCaseService(app(AuditLogger::class));

        $case = $service->create($reporter, [
            'category' => 'pelecehan atasan',
            'subject' => 'Laporan atasan',
            'description' => 'Detail kasus',
            'anonymous' => true,
        ]);

        $this->assertSame('highly_sensitive', $case->classification);
        $this->assertTrue($case->assignments()->where('user_id', $handler->id)->exists());
        $this->assertTrue($case->events()->where('event', 'case_submitted')->exists());
        $this->assertNull($case->reporter_id);
    }
}
