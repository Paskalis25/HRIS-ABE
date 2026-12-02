<?php

namespace App\Http\Controllers;

use App\Models\SensitiveCase;
use App\Models\SensitiveCaseAssignment;
use App\Models\SensitiveCaseNote;
use App\Models\User;
use App\Services\HR\SensitiveCaseService;
use Illuminate\Http\Request;

class SensitiveCaseController extends Controller
{
    public function __construct(private SensitiveCaseService $service) {}

    private function canManage(): bool
    {
        return auth()->user()?->can('sensitive_cases.manage') || false;
    }

    private function isAssigned(SensitiveCase $case): bool
    {
        return $case->assignments()->where('user_id', auth()->id())->exists();
    }

    public function index()
    {
        $query = SensitiveCase::query();
        if (! $this->canManage()) {
            $query->where(function ($q) {
                $q->where('reporter_id', auth()->id())
                    ->orWhereHas('assignments', fn ($a) => $a->where('user_id', auth()->id()));
            });
        }
        $cases = $query->orderByDesc('created_at')->paginate(15);

        return view('sensitive-cases.index', compact('cases'));
    }

    public function create()
    {
        abort_unless(auth()->user()?->can('sensitive_cases.submit'), 403);

        return view('sensitive-cases.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()?->can('sensitive_cases.submit'), 403);
        $data = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'anonymous' => ['boolean'],
        ]);
        $case = $this->service->create(auth()->user(), $data);

        return redirect()->route('sensitive-cases.show', $case)->with('status', 'Laporan diterima: '.$case->code);
    }

    public function show(SensitiveCase $sensitiveCase)
    {
        $isReporter = $sensitiveCase->reporter_id === auth()->id();
        abort_unless($this->canManage() || $this->isAssigned($sensitiveCase) || $isReporter, 403);
        $this->service->logAccess($sensitiveCase, auth()->user(), 'case_viewed');
        $sensitiveCase->load(['assignments.user', 'notes.author', 'events.actor']);
        $canViewContent = $this->canManage() || $this->isAssigned($sensitiveCase);
        $users = $canViewContent && auth()->user()?->can('sensitive_cases.assign')
            ? User::orderBy('name')->get()
            : collect();

        return view('sensitive-cases.show', compact('sensitiveCase', 'canViewContent', 'users'));
    }

    public function assign(Request $request, SensitiveCase $sensitiveCase)
    {
        abort_unless(auth()->user()?->can('sensitive_cases.assign'), 403);
        $data = $request->validate(['user_id' => ['required', 'exists:users,id'], 'role' => ['nullable', 'string', 'max:50']]);
        SensitiveCaseAssignment::create([
            'sensitive_case_id' => $sensitiveCase->id,
            'user_id' => $data['user_id'],
            'role' => $data['role'] ?? 'handler',
            'assigned_by' => auth()->id(),
        ]);
        $sensitiveCase->update(['status' => 'assigned']);
        $this->service->logAccess($sensitiveCase, auth()->user(), 'case_assigned', ['user_id' => $data['user_id']]);

        return back()->with('status', 'Kasus ditugaskan.');
    }

    public function addNote(Request $request, SensitiveCase $sensitiveCase)
    {
        abort_unless($this->canManage() || $this->isAssigned($sensitiveCase), 403);
        $data = $request->validate(['content' => ['required', 'string']]);
        SensitiveCaseNote::create([
            'sensitive_case_id' => $sensitiveCase->id,
            'author_id' => auth()->id(),
            'content' => $data['content'],
        ]);
        $this->service->logAccess($sensitiveCase, auth()->user(), 'note_added', [
            'note_id' => $sensitiveCase->notes()->latest()->first()?->id,
        ]);

        return back()->with('status', 'Catatan ditambahkan.');
    }

    public function changeStatus(Request $request, SensitiveCase $sensitiveCase)
    {
        abort_unless($this->canManage(), 403);
        $data = $request->validate(['status' => ['required', 'in:open,assigned,in_progress,resolved,closed']]);
        $sensitiveCase->update(['status' => $data['status']]);
        $this->service->logAccess($sensitiveCase, auth()->user(), 'status_changed', ['status' => $data['status']]);

        return back()->with('status', 'Status kasus diperbarui.');
    }

    public function edit(SensitiveCase $sensitiveCase)
    {
        abort(404);
    }

    public function update(Request $request, SensitiveCase $sensitiveCase)
    {
        abort(404);
    }

    public function destroy(SensitiveCase $sensitiveCase)
    {
        abort(404);
    }
}
