<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\OfferApproval;
use App\Models\OnboardingCase;
use App\Models\OnboardingDocument;
use App\Models\OnboardingTask;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class OnboardingCaseController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index()
    {
        $cases = OnboardingCase::with('employee')->orderByDesc('created_at')->paginate(15);

        return view('onboarding.cases.index', compact('cases'));
    }

    public function create()
    {
        $employees = Employee::orderBy('last_name')->get();

        return view('onboarding.cases.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'status' => ['required', 'string', 'max:30'],
            'start_date' => ['nullable', 'date'],
            'target_completion_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
        $case = OnboardingCase::create($data);
        $this->audit->log('onboarding_case.created', OnboardingCase::class, $case->id);

        return redirect()->route('onboarding-cases.show', $case)->with('status', 'Onboarding case created.');
    }

    public function show(OnboardingCase $onboardingCase)
    {
        $onboardingCase->load(['employee', 'tasks.assignee', 'documents', 'offerApprovals.approver']);
        $readiness = $onboardingCase->readiness();

        return view('onboarding.cases.show', compact('onboardingCase', 'readiness'));
    }

    public function edit(OnboardingCase $onboardingCase)
    {
        $employees = Employee::orderBy('last_name')->get();

        return view('onboarding.cases.edit', compact('onboardingCase', 'employees'));
    }

    public function update(Request $request, OnboardingCase $onboardingCase)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'status' => ['required', 'string', 'max:30'],
            'start_date' => ['nullable', 'date'],
            'target_completion_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
        if ($data['status'] === 'completed' && ! $onboardingCase->completed_at) {
            if (! $onboardingCase->readiness()['is_ready']) {
                return back()->with('error', 'Onboarding belum siap: tugas, dokumen wajib, dan approval offer harus lengkap.');
            }
            $data['completed_at'] = now();
        }
        $onboardingCase->update($data);
        $this->audit->log('onboarding_case.updated', OnboardingCase::class, $onboardingCase->id);

        return redirect()->route('onboarding-cases.show', $onboardingCase)->with('status', 'Updated.');
    }

    public function destroy(OnboardingCase $onboardingCase)
    {
        $onboardingCase->delete();
        $this->audit->log('onboarding_case.deleted', OnboardingCase::class, $onboardingCase->id);

        return redirect()->route('onboarding-cases.index')->with('status', 'Deleted.');
    }

    public function storeTask(Request $request, OnboardingCase $onboardingCase)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', 'string', 'max:30'],
        ]);
        $task = $onboardingCase->tasks()->create($data);
        $this->audit->log('onboarding_task.created', OnboardingTask::class, $task->id);

        return back()->with('status', 'Task added.');
    }

    public function updateTask(Request $request, OnboardingTask $task)
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'max:30'],
        ]);
        if ($data['status'] === 'done' && ! $task->completed_at) {
            $data['completed_at'] = now();
        }
        $task->update($data);
        $this->audit->log('onboarding_task.updated', OnboardingTask::class, $task->id, $data);

        return back()->with('status', 'Task updated.');
    }

    public function storeDocument(Request $request, OnboardingCase $onboardingCase)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:50'],
            'required' => ['boolean'],
            'status' => ['required', 'string', 'max:30'],
        ]);
        if (in_array($data['type'], ['offer', 'contract'], true)
            && in_array($data['status'], ['sent', 'signed', 'received'], true)
            && ! $onboardingCase->offerApprovals()->where('status', 'approved')->exists()) {
            return back()->with('error', 'Dokumen offer/kontrak tidak boleh diproses sebelum approval disetujui.');
        }
        $doc = $onboardingCase->documents()->create($data);
        $this->audit->log('onboarding_document.created', OnboardingDocument::class, $doc->id);

        return back()->with('status', 'Document added.');
    }

    public function updateDocument(Request $request, OnboardingDocument $document)
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'max:30'],
        ]);
        if (in_array($data['status'], ['sent', 'signed', 'received'], true)
            && in_array($document->type, ['offer', 'contract'], true)
            && ! $document->case->offerApprovals()->where('status', 'approved')->exists()) {
            return back()->with('error', 'Dokumen offer/kontrak tidak boleh diproses sebelum approval disetujui.');
        }
        if (in_array($data['status'], ['sent'], true) && ! $document->sent_at) {
            $data['sent_at'] = now();
        }
        if (in_array($data['status'], ['signed', 'received'], true) && ! $document->signed_at) {
            $data['signed_at'] = now();
        }
        $document->update($data);
        $this->audit->log('onboarding_document.updated', OnboardingDocument::class, $document->id, $data);

        return back()->with('status', 'Document updated.');
    }

    public function requestOfferApproval(Request $request, OnboardingCase $onboardingCase)
    {
        $data = $request->validate([
            'document_name' => ['required', 'string', 'max:255'],
        ]);
        $approval = $onboardingCase->offerApprovals()->create([
            'document_name' => $data['document_name'],
            'status' => 'pending',
        ]);
        $this->audit->log('offer_approval.requested', OfferApproval::class, $approval->id);

        return back()->with('status', 'Offer approval requested.');
    }

    public function decideOfferApproval(Request $request, OfferApproval $approval)
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'notes' => ['nullable', 'string'],
        ]);
        $approval->update([
            'status' => $data['status'],
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'notes' => $data['notes'] ?? null,
        ]);
        $this->audit->log('offer_approval.decided', OfferApproval::class, $approval->id, $data);

        return back()->with('status', 'Offer approval updated.');
    }
}
