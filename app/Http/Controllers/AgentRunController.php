<?php

namespace App\Http\Controllers;

use App\Models\AgentApproval;
use App\Models\AgentRun;
use App\Models\CandidateApplication;
use App\Services\AI\AgentOrchestrator;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgentRunController extends Controller
{
    public function __construct(
        private AgentOrchestrator $orchestrator,
        private AuditLogger $audit,
    ) {}

    public function index()
    {
        $runs = AgentRun::with('initiator')->orderByDesc('created_at')->paginate(15);

        return view('agents.runs.index', compact('runs'));
    }

    public function create()
    {
        return view('agents.runs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'agent_type' => ['required', 'in:helpdesk,employee,recruitment,hr_general'],
            'goal' => ['required', 'string', 'min:3', 'max:1000'],
            'candidate_id' => ['nullable', 'integer'],
            'candidate_application_id' => ['nullable', 'integer'],
            'leave_type_id' => ['nullable', 'integer'],
        ]);
        $context = array_filter([
            'candidate_id' => $data['candidate_id'] ?? null,
            'candidate_application_id' => $data['candidate_application_id'] ?? null,
            'leave_type_id' => $data['leave_type_id'] ?? null,
        ], fn ($value) => $value !== null);

        $run = $this->orchestrator->start(auth()->user(), $data['agent_type'], $data['goal'], $context);

        return redirect()->route('agent-runs.show', $run)->with('status', 'Agent dijalankan.');
    }

    public function show(AgentRun $agentRun)
    {
        abort_unless($agentRun->initiated_by === auth()->id()
            || auth()->user()?->can('agents.approve_actions'), 403);
        $agentRun->load('initiator', 'steps', 'toolCalls', 'approvals.approver', 'knowledgeSources');

        return view('agents.runs.show', compact('agentRun'));
    }

    public function decide(Request $request, AgentApproval $approval)
    {
        abort_unless(auth()->user()?->can('agents.approve_actions'), 403);
        $data = $request->validate(['status' => ['required', 'in:approved,rejected'], 'reason' => ['nullable', 'string']]);
        if ($approval->status !== 'pending') {
            return back()->with('error', 'Approval sudah diproses.');
        }

        DB::transaction(function () use ($approval, $data) {
            if ($data['status'] === 'approved' && $approval->action === 'shortlist_candidate') {
                $applicationId = $approval->payload['candidate_application_id'] ?? null;
                $application = CandidateApplication::find($applicationId);
                if (! $application) {
                    throw new \RuntimeException('Lamaran tidak ditemukan.');
                }
                $application->update(['stage' => 'shortlisted']);
            }
            $approval->update([
                'status' => $data['status'],
                'approver_id' => auth()->id(),
                'decided_at' => now(),
                'reason' => $data['reason'] ?? null,
            ]);
            $approval->run->update([
                'status' => $data['status'] === 'approved' ? 'completed' : 'canceled',
                'finished_at' => now(),
            ]);
        });

        $this->audit->log('agent_approval.decided', AgentApproval::class, $approval->id, [
            'status' => $data['status'],
            'action' => $approval->action,
        ]);

        return back()->with('status', 'Approval diproses.');
    }

    public function edit(AgentRun $agentRun)
    {
        abort(404);
    }

    public function update(Request $request, AgentRun $agentRun)
    {
        abort(404);
    }

    public function destroy(AgentRun $agentRun)
    {
        abort(404);
    }
}
