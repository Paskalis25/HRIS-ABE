<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\PayrollPeriod;
use App\Models\PayrollRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class LeaveAndPayrollTest extends TestCase
{
    use RefreshDatabase;

    private function employeeFor(User $user): Employee
    {
        return Employee::factory()->create(['user_id' => $user->id]);
    }

    public function test_employee_sees_only_own_leave_requests(): void
    {
        $user = User::factory()->create();
        $employee = $this->employeeFor($user);
        $other = Employee::factory()->create();
        $type = LeaveType::create([
            'name' => 'Cuti Tahunan', 'code' => 'ANNUAL', 'default_days' => 12,
        ]);
        LeaveRequest::create([
            'employee_id' => $employee->id, 'leave_type_id' => $type->id,
            'start_date' => now(), 'end_date' => now()->addDay(), 'days' => 2, 'status' => 'pending',
        ]);
        LeaveRequest::create([
            'employee_id' => $other->id, 'leave_type_id' => $type->id,
            'start_date' => now(), 'end_date' => now()->addDay(), 'days' => 2, 'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get(route('leave-requests.index'));
        $response->assertOk();
        $response->assertSee($employee->full_name);
        $response->assertDontSee($other->full_name);
    }

    public function test_approval_deducts_leave_balance(): void
    {
        $approver = User::factory()->create();
        Permission::findOrCreate('leave.manage', 'web');
        $approver->givePermissionTo('leave.manage');
        $employee = Employee::factory()->create();
        $type = LeaveType::create([
            'name' => 'Cuti Tahunan', 'code' => 'ANNUAL', 'default_days' => 12,
        ]);
        $balance = LeaveBalance::create([
            'employee_id' => $employee->id, 'leave_type_id' => $type->id,
            'year' => now()->year, 'entitlement' => 12, 'used' => 0,
        ]);
        $request = LeaveRequest::create([
            'employee_id' => $employee->id, 'leave_type_id' => $type->id,
            'start_date' => now(), 'end_date' => now()->addDay(), 'days' => 2, 'status' => 'pending',
        ]);

        $this->actingAs($approver)
            ->patch(route('leave-requests.decide', $request), ['status' => 'approved'])
            ->assertSessionHas('status');

        $this->assertSame(2, $balance->fresh()->used);
        $this->assertDatabaseHas('leave_requests', ['id' => $request->id, 'status' => 'approved']);
    }

    public function test_employee_cannot_view_another_payslip(): void
    {
        $user = User::factory()->create();
        $employee = $this->employeeFor($user);
        $other = Employee::factory()->create();
        $period = PayrollPeriod::create([
            'name' => 'November', 'start_date' => now(), 'end_date' => now(), 'status' => 'draft',
        ]);
        $record = PayrollRecord::create([
            'payroll_period_id' => $period->id, 'employee_id' => $other->id,
            'gross' => 1000, 'deductions' => 100, 'net' => 900,
        ]);

        $this->actingAs($user)->get(route('payroll.records.show', $record))->assertForbidden();
    }
}
