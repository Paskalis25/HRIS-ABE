<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveApproval;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaveRequestController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    private function canManage(): bool
    {
        return auth()->user()?->can('leave.manage') || auth()->user()?->hasRole('hr_admin') || false;
    }

    private function ownEmployeeId(): ?int
    {
        return auth()->user()?->employee?->id;
    }

    public function index()
    {
        $query = LeaveRequest::with(['employee', 'leaveType'])->orderByDesc('created_at');
        if (! $this->canManage()) {
            $query->where('employee_id', $this->ownEmployeeId());
        }
        $requests = $query->paginate(15);

        return view('leave.requests.index', compact('requests'));
    }

    public function create()
    {
        $leaveTypes = LeaveType::orderBy('name')->get();
        $balances = LeaveBalance::where('employee_id', $this->ownEmployeeId())
            ->where('year', now()->year)
            ->with('leaveType')
            ->get();

        $employees = $this->canManage() ? Employee::orderBy('last_name')->get() : collect();

        return view('leave.requests.create', compact('leaveTypes', 'balances', 'employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string'],
        ]);

        $employeeId = $this->canManage()
            ? $request->input('employee_id')
            : $this->ownEmployeeId();
        if (! $employeeId) {
            return back()->with('error', 'Akun tidak memiliki data karyawan.');
        }

        $start = Carbon::parse($data['start_date']);
        $end = Carbon::parse($data['end_date']);
        $days = $start->diffInDays($end) + 1;

        $balance = LeaveBalance::where('employee_id', $employeeId)
            ->where('leave_type_id', $data['leave_type_id'])
            ->where('year', $start->year)
            ->first();
        if ($balance && $balance->remaining < $days) {
            return back()->with('error', 'Saldo cuti tidak mencukupi.');
        }

        $leave = LeaveRequest::create([
            'employee_id' => $employeeId,
            'leave_type_id' => $data['leave_type_id'],
            'start_date' => $start,
            'end_date' => $end,
            'days' => $days,
            'reason' => $data['reason'] ?? null,
            'status' => 'pending',
        ]);
        $this->audit->log('leave_request.created', LeaveRequest::class, $leave->id, ['days' => $days]);

        return redirect()->route('leave-requests.show', $leave)->with('status', 'Pengajuan cuti dibuat.');
    }

    public function show(LeaveRequest $leaveRequest)
    {
        if (! $this->canManage() && $leaveRequest->employee_id !== $this->ownEmployeeId()) {
            abort(403);
        }
        $leaveRequest->load(['employee', 'leaveType', 'approver', 'approvals.approver']);

        return view('leave.requests.show', compact('leaveRequest'));
    }

    public function decide(Request $request, LeaveRequest $leaveRequest)
    {
        if (! $this->canManage()) {
            abort(403);
        }
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'notes' => ['nullable', 'string'],
        ]);
        if ($leaveRequest->status !== 'pending') {
            return back()->with('error', 'Pengajuan sudah diproses.');
        }

        try {
            DB::transaction(function () use ($leaveRequest, $data) {
                if ($data['status'] === 'approved') {
                    $balance = LeaveBalance::where('employee_id', $leaveRequest->employee_id)
                        ->where('leave_type_id', $leaveRequest->leave_type_id)
                        ->where('year', $leaveRequest->start_date->year)
                        ->first();
                    if (! $balance || $balance->remaining < $leaveRequest->days) {
                        throw new \RuntimeException('Saldo cuti tidak mencukupi.');
                    }
                    $balance->increment('used', $leaveRequest->days);
                }
                $leaveRequest->update([
                    'status' => $data['status'],
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);
                LeaveApproval::create([
                    'leave_request_id' => $leaveRequest->id,
                    'approver_id' => auth()->id(),
                    'status' => $data['status'],
                    'notes' => $data['notes'] ?? null,
                    'decided_at' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $this->audit->log('leave_request.decided', LeaveRequest::class, $leaveRequest->id, ['status' => $data['status']]);
        if ($leaveRequest->employee?->user) {
            app(NotificationService::class)->notify(
                $leaveRequest->employee->user,
                'Status pengajuan cuti',
                'Pengajuan cuti Anda telah '.$data['status'].'.'
            );
        }

        return back()->with('status', 'Pengajuan cuti diproses.');
    }

    public function cancel(LeaveRequest $leaveRequest)
    {
        if (! $this->canManage() && $leaveRequest->employee_id !== $this->ownEmployeeId()) {
            abort(403);
        }
        if ($leaveRequest->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan pending yang dapat dibatalkan.');
        }
        $leaveRequest->update(['status' => 'cancelled']);
        $this->audit->log('leave_request.cancelled', LeaveRequest::class, $leaveRequest->id);

        return back()->with('status', 'Pengajuan cuti dibatalkan.');
    }

    public function edit(LeaveRequest $leaveRequest)
    {
        abort(404);
    }

    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        abort(404);
    }

    public function destroy(LeaveRequest $leaveRequest)
    {
        abort(404);
    }
}
