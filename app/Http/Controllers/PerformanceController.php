<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\PerformanceCycle;
use App\Models\PerformanceFeedback;
use App\Models\PerformanceGoal;
use App\Models\PerformanceReview;
use App\Models\PerformanceReviewApproval;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    private function canManageCycle(): bool
    {
        return auth()->user()?->can('performance.manage_cycle') || false;
    }

    public function cycles()
    {
        $cycles = PerformanceCycle::orderByDesc('start_date')->paginate(15);

        return view('performance.cycles.index', compact('cycles'));
    }

    public function createCycle()
    {
        abort_unless($this->canManageCycle(), 403);

        return view('performance.cycles.create');
    }

    public function storeCycle(Request $request)
    {
        abort_unless($this->canManageCycle(), 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:draft,active,closed'],
        ]);
        PerformanceCycle::create($data);
        $this->audit->log('performance_cycle.created', PerformanceCycle::class);

        return redirect()->route('performance.cycles.index')->with('status', 'Siklus dibuat.');
    }

    public function showCycle(PerformanceCycle $performanceCycle)
    {
        $performanceCycle->load(['goals.employee', 'reviews.employee', 'feedback.reviewer']);
        $employees = Employee::orderBy('last_name')->get();

        return view('performance.cycles.show', compact('performanceCycle', 'employees'));
    }

    public function storeGoal(Request $request, PerformanceCycle $performanceCycle)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'target' => ['nullable', 'string', 'max:255'],
        ]);
        PerformanceGoal::create([
            'performance_cycle_id' => $performanceCycle->id,
            'employee_id' => $data['employee_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'target' => $data['target'] ?? null,
            'status' => 'draft',
        ]);
        $this->audit->log('performance_goal.created', PerformanceGoal::class, null, ['cycle_id' => $performanceCycle->id]);

        return back()->with('status', 'Tujuan dibuat.');
    }

    public function storeFeedback(Request $request, PerformanceCycle $performanceCycle)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'type' => ['required', 'in:self,peer,manager'],
            'content' => ['required', 'string'],
        ]);
        PerformanceFeedback::create([
            'performance_cycle_id' => $performanceCycle->id,
            'employee_id' => $data['employee_id'],
            'reviewer_id' => auth()->id(),
            'type' => $data['type'],
            'content' => $data['content'],
        ]);
        $this->audit->log('performance_feedback.created', PerformanceFeedback::class, null, ['cycle_id' => $performanceCycle->id]);

        return back()->with('status', 'Umpan balik dicatat.');
    }

    public function reviews()
    {
        $query = PerformanceReview::with(['employee', 'cycle'])->orderByDesc('created_at');
        if (! auth()->user()?->can('performance.approve')) {
            $employeeId = auth()->user()?->employee?->id;
            $query->where('employee_id', $employeeId);
        }
        $reviews = $query->paginate(15);

        return view('performance.reviews.index', compact('reviews'));
    }

    public function createReview(PerformanceCycle $performanceCycle)
    {
        $employees = Employee::orderBy('last_name')->get();

        return view('performance.reviews.create', compact('performanceCycle', 'employees'));
    }

    public function storeReview(Request $request, PerformanceCycle $performanceCycle)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'manager_id' => ['nullable', 'exists:employees,id'],
            'draft_content' => ['required', 'string'],
        ]);
        $review = PerformanceReview::create([
            'performance_cycle_id' => $performanceCycle->id,
            'employee_id' => $data['employee_id'],
            'manager_id' => $data['manager_id'] ?? null,
            'draft_content' => $data['draft_content'],
            'status' => 'draft',
        ]);
        $this->audit->log('performance_review.created', PerformanceReview::class, $review->id);

        return redirect()->route('performance.reviews.show', $review)->with('status', 'Draf review dibuat.');
    }

    public function showReview(PerformanceReview $performanceReview)
    {
        abort_unless($performanceReview->employee_id === auth()->user()?->employee?->id
            || auth()->user()?->can('performance.approve'), 403);
        $performanceReview->load('employee', 'cycle', 'manager', 'approvals.approver');

        return view('performance.reviews.show', compact('performanceReview'));
    }

    public function updateDraft(Request $request, PerformanceReview $performanceReview)
    {
        abort_unless($performanceReview->status === 'draft', 403);
        $data = $request->validate(['draft_content' => ['required', 'string']]);
        $performanceReview->update($data);
        $this->audit->log('performance_review.updated', PerformanceReview::class, $performanceReview->id);

        return back()->with('status', 'Draf diperbarui.');
    }

    public function submit(PerformanceReview $performanceReview)
    {
        abort_unless($performanceReview->status === 'draft', 403);
        $performanceReview->update(['status' => 'submitted']);
        PerformanceReviewApproval::create([
            'performance_review_id' => $performanceReview->id,
            'approver_id' => auth()->id(),
            'status' => 'pending',
        ]);
        $this->audit->log('performance_review.submitted', PerformanceReview::class, $performanceReview->id);

        return back()->with('status', 'Draf dikirim untuk persetujuan.');
    }

    public function approve(Request $request, PerformanceReviewApproval $approval)
    {
        abort_unless(auth()->user()?->can('performance.approve'), 403);
        $data = $request->validate(['status' => ['required', 'in:approved,rejected'], 'notes' => ['nullable', 'string']]);
        if ($approval->status !== 'pending') {
            return back()->with('error', 'Approval sudah diproses.');
        }

        $review = $approval->review;
        if ($data['status'] === 'approved') {
            $review->update([
                'final_content' => $review->draft_content,
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        } else {
            $review->update(['status' => 'draft']);
        }
        $approval->update([
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
            'decided_at' => now(),
        ]);
        $this->audit->log('performance_review.approved', PerformanceReview::class, $review->id, $data);

        return back()->with('status', 'Review diproses.');
    }
}
