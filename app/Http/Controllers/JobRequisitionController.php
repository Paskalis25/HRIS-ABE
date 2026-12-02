<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\JobRequisition;
use App\Models\Position;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class JobRequisitionController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index()
    {
        $requisitions = JobRequisition::with(['department', 'position', 'requester', 'hiringManager'])
            ->orderByDesc('created_at')->paginate(15);

        return view('recruitment.requisitions.index', compact('requisitions'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        $positions = Position::orderBy('title')->get();
        $managers = Employee::orderBy('last_name')->get();

        return view('recruitment.requisitions.create', compact('departments', 'positions', 'managers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'hiring_manager_id' => ['nullable', 'exists:employees,id'],
            'status' => ['required', 'string', 'max:30'],
            'headcount' => ['required', 'integer', 'min:1'],
            'employment_type' => ['nullable', 'string', 'max:50'],
            'salary_range' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'requirements' => ['nullable', 'string'],
        ]);
        $data['requested_by'] = auth()->id();
        $req = JobRequisition::create($data);

        $this->audit->log('job_requisition.created', JobRequisition::class, $req->id);

        return redirect()->route('job-requisitions.index')->with('status', 'Job requisition created.');
    }

    public function show(JobRequisition $jobRequisition)
    {
        $jobRequisition->load(['department', 'position', 'requester', 'hiringManager', 'postings']);

        return view('recruitment.requisitions.show', compact('jobRequisition'));
    }

    public function edit(JobRequisition $jobRequisition)
    {
        $departments = Department::orderBy('name')->get();
        $positions = Position::orderBy('title')->get();
        $managers = Employee::orderBy('last_name')->get();

        return view('recruitment.requisitions.edit', compact('jobRequisition', 'departments', 'positions', 'managers'));
    }

    public function update(Request $request, JobRequisition $jobRequisition)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'hiring_manager_id' => ['nullable', 'exists:employees,id'],
            'status' => ['required', 'string', 'max:30'],
            'headcount' => ['required', 'integer', 'min:1'],
            'employment_type' => ['nullable', 'string', 'max:50'],
            'salary_range' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'requirements' => ['nullable', 'string'],
        ]);
        $jobRequisition->update($data);
        $this->audit->log('job_requisition.updated', JobRequisition::class, $jobRequisition->id);

        return redirect()->route('job-requisitions.index')->with('status', 'Job requisition updated.');
    }

    public function destroy(JobRequisition $jobRequisition)
    {
        $jobRequisition->delete();
        $this->audit->log('job_requisition.deleted', JobRequisition::class, $jobRequisition->id);

        return redirect()->route('job-requisitions.index')->with('status', 'Job requisition deleted.');
    }
}
