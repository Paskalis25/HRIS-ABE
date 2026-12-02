<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class LeaveTypeController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index()
    {
        $leaveTypes = LeaveType::orderBy('name')->paginate(15);

        return view('leave.types.index', compact('leaveTypes'));
    }

    public function create()
    {
        return view('leave.types.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:leave_types,code'],
            'default_days' => ['required', 'integer', 'min:0'],
            'is_paid' => ['boolean'],
            'requires_approval' => ['boolean'],
            'description' => ['nullable', 'string'],
        ]);
        LeaveType::create($data);
        $this->audit->log('leave_type.created', LeaveType::class);

        return redirect()->route('leave-types.index')->with('status', 'Jenis cuti dibuat.');
    }

    public function show(LeaveType $leaveType)
    {
        return view('leave.types.show', compact('leaveType'));
    }

    public function edit(LeaveType $leaveType)
    {
        return view('leave.types.edit', compact('leaveType'));
    }

    public function update(Request $request, LeaveType $leaveType)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:leave_types,code,'.$leaveType->id],
            'default_days' => ['required', 'integer', 'min:0'],
            'is_paid' => ['boolean'],
            'requires_approval' => ['boolean'],
            'description' => ['nullable', 'string'],
        ]);
        $leaveType->update($data);
        $this->audit->log('leave_type.updated', LeaveType::class, $leaveType->id);

        return redirect()->route('leave-types.index')->with('status', 'Jenis cuti diperbarui.');
    }

    public function destroy(LeaveType $leaveType)
    {
        $leaveType->delete();
        $this->audit->log('leave_type.deleted', LeaveType::class, $leaveType->id);

        return redirect()->route('leave-types.index')->with('status', 'Jenis cuti dihapus.');
    }
}
