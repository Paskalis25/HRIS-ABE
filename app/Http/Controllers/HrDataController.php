<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeChangeRequest;
use App\Models\HrDataDiscrepancy;
use App\Services\AuditLogger;
use App\Services\HR\HrDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HrDataController extends Controller
{
    private const CRITICAL_FIELDS = ['email', 'phone', 'employment_status', 'department_id', 'position_id', 'manager_id'];

    public function __construct(
        private AuditLogger $audit,
        private HrDataService $service,
    ) {}

    public function discrepancies()
    {
        $discrepancies = HrDataDiscrepancy::with('employee')->orderByDesc('detected_at')->paginate(15);

        return view('hr-data.discrepancies', compact('discrepancies'));
    }

    public function detect()
    {
        $count = $this->service->detect();
        $this->audit->log('hr_data.detected', HrDataDiscrepancy::class, null, ['count' => $count]);

        return back()->with('status', "Discrepancy baru: {$count}");
    }

    public function resolve(Request $request, HrDataDiscrepancy $discrepancy)
    {
        $data = $request->validate(['status' => ['required', 'in:resolved,ignored']]);
        $discrepancy->update([
            'status' => $data['status'],
            'resolved_by' => auth()->id(),
        ]);
        $this->audit->log('hr_data.discrepancy_resolved', HrDataDiscrepancy::class, $discrepancy->id, $data);

        return back()->with('status', 'Discrepancy diproses.');
    }

    public function changeRequests()
    {
        $requests = EmployeeChangeRequest::with(['employee', 'requester', 'approver'])
            ->orderByDesc('created_at')->paginate(15);

        return view('hr-data.change-requests', compact('requests'));
    }

    public function createChangeRequest()
    {
        $employees = Employee::orderBy('last_name')->get();

        return view('hr-data.change-request-create', compact('employees'));
    }

    public function storeChangeRequest(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'field' => ['required', 'in:'.implode(',', self::CRITICAL_FIELDS)],
            'new_value' => ['required', 'string'],
            'reason' => ['nullable', 'string'],
        ]);
        $employee = Employee::findOrFail($data['employee_id']);
        $requestRecord = EmployeeChangeRequest::create([
            'employee_id' => $employee->id,
            'requester_id' => auth()->id(),
            'field' => $data['field'],
            'old_value' => (string) $employee->{$data['field']},
            'new_value' => $data['new_value'],
            'reason' => $data['reason'] ?? null,
            'status' => 'pending',
        ]);
        $this->audit->log('employee_change_request.created', EmployeeChangeRequest::class, $requestRecord->id);

        return back()->with('status', 'Permintaan perubahan dibuat dan menunggu approval.');
    }

    public function decideChange(Request $request, EmployeeChangeRequest $changeRequest)
    {
        abort_unless(auth()->user()?->can('employees.approve_changes'), 403);
        $data = $request->validate(['status' => ['required', 'in:approved,rejected']]);
        if ($changeRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan sudah diproses.');
        }

        DB::transaction(function () use ($changeRequest, $data) {
            if ($data['status'] === 'approved') {
                $changeRequest->employee->update([
                    $changeRequest->field => $changeRequest->new_value,
                ]);
            }
            $changeRequest->update([
                'status' => $data['status'],
                'approver_id' => auth()->id(),
                'decided_at' => now(),
            ]);
        });

        $this->audit->log('employee_change_request.decided', EmployeeChangeRequest::class, $changeRequest->id, [
            'status' => $data['status'],
            'field' => $changeRequest->field,
        ]);

        return back()->with('status', 'Permintaan perubahan diproses.');
    }
}
