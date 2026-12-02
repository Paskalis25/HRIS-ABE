<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\CandidateApplication;
use App\Models\JobPosting;
use App\Models\JobRequisition;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class CandidateApplicationController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index()
    {
        $applications = CandidateApplication::with(['candidate', 'posting', 'requisition'])
            ->orderByDesc('created_at')->paginate(15);

        return view('recruitment.applications.index', compact('applications'));
    }

    public function create()
    {
        $candidates = Candidate::orderBy('last_name')->get();
        $postings = JobPosting::orderBy('title')->get();
        $requisitions = JobRequisition::orderBy('title')->get();

        return view('recruitment.applications.create', compact('candidates', 'postings', 'requisitions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'candidate_id' => ['required', 'exists:candidates,id'],
            'job_posting_id' => ['nullable', 'exists:job_postings,id'],
            'job_requisition_id' => ['nullable', 'exists:job_requisitions,id'],
            'stage' => ['required', 'string', 'max:30'],
            'status' => ['required', 'string', 'max:30'],
        ]);
        $app = CandidateApplication::create($data);
        $this->audit->log('candidate_application.created', CandidateApplication::class, $app->id);

        return redirect()->route('candidate-applications.index')->with('status', 'Application created.');
    }

    public function show(CandidateApplication $candidateApplication)
    {
        $candidateApplication->load(['candidate', 'posting', 'requisition', 'interviews.interviewer', 'approver']);

        return view('recruitment.applications.show', compact('candidateApplication'));
    }

    public function updateStage(Request $request, CandidateApplication $candidateApplication)
    {
        $data = $request->validate([
            'stage' => ['required', 'string', 'max:30'],
            'status' => ['required', 'string', 'max:30'],
            'screening_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'screening_notes' => ['nullable', 'string'],
        ]);
        $candidateApplication->update($data);
        $this->audit->log('candidate_application.stage_updated', CandidateApplication::class, $candidateApplication->id, $data);

        return back()->with('status', 'Stage updated.');
    }

    public function approveShortlist(CandidateApplication $candidateApplication)
    {
        if ($candidateApplication->stage !== 'shortlisted') {
            return back()->with('error', 'Application is not in shortlisted stage.');
        }
        $candidateApplication->update([
            'shortlist_approved_by' => auth()->id(),
            'shortlist_approved_at' => now(),
        ]);
        $this->audit->log('candidate_application.shortlist_approved', CandidateApplication::class, $candidateApplication->id);

        return back()->with('status', 'Shortlist approved.');
    }
}
