<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LearningAssignment;
use App\Models\LearningProgress;
use App\Models\LearningRecommendation;
use App\Services\AuditLogger;
use App\Services\HR\LearningRecommendationService;
use Illuminate\Http\Request;

class LearningController extends Controller
{
    public function __construct(
        private AuditLogger $audit,
        private LearningRecommendationService $recommendations,
    ) {}

    private function canManage(): bool
    {
        return auth()->user()?->can('learning.manage') || auth()->user()?->hasRole('learning_coordinator') || false;
    }

    public function index()
    {
        $employee = auth()->user()?->employee;
        $assignments = $employee?->id;
        $employeeAssignments = $assignments
            ? LearningAssignment::where('employee_id', $assignments)->with(['course', 'progress'])->get()
            : collect();
        $employeeRecommendations = $assignments
            ? LearningRecommendation::where('employee_id', $assignments)->with(['course', 'skill'])->get()
            : collect();

        return view('learning.dashboard', compact('employeeAssignments', 'employeeRecommendations'));
    }

    public function generate(Request $request)
    {
        abort_unless($this->canManage(), 403);
        $data = $request->validate(['employee_id' => ['required', 'exists:employees,id']]);
        $count = $this->recommendations->generate(Employee::findOrFail($data['employee_id']));
        $this->audit->log('learning.recommendations_generated', Employee::class, $data['employee_id'], ['count' => $count]);

        return back()->with('status', "Rekomendasi dibuat: {$count}");
    }

    public function assign(Request $request)
    {
        abort_unless($this->canManage(), 403);
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'learning_course_id' => ['required', 'exists:learning_courses,id'],
            'due_date' => ['nullable', 'date'],
        ]);
        $assignment = LearningAssignment::create([
            'employee_id' => $data['employee_id'],
            'learning_course_id' => $data['learning_course_id'],
            'assigned_by' => auth()->id(),
            'due_date' => $data['due_date'] ?? null,
            'status' => 'assigned',
        ]);
        LearningProgress::create(['learning_assignment_id' => $assignment->id]);
        $this->audit->log('learning.assigned', LearningAssignment::class, $assignment->id);

        return back()->with('status', 'Kursus ditugaskan.');
    }

    public function updateProgress(Request $request, LearningAssignment $learningAssignment)
    {
        abort_unless($this->canManage() || $learningAssignment->employee_id === auth()->user()?->employee?->id, 403);
        $data = $request->validate(['progress_percent' => ['required', 'integer', 'min:0', 'max:100']]);
        $progress = $learningAssignment->progress ?: new LearningProgress(['learning_assignment_id' => $learningAssignment->id]);
        $progress->progress_percent = $data['progress_percent'];
        $progress->status = $data['progress_percent'] === 100 ? 'completed' : 'in_progress';
        if ($data['progress_percent'] === 100 && ! $progress->completed_at) {
            $progress->completed_at = now();
        }
        $progress->save();
        $this->audit->log('learning.progress_updated', LearningProgress::class, $progress->id, $data);

        return back()->with('status', 'Progres diperbarui.');
    }
}
