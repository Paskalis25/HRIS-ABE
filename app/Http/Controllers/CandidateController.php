<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index()
    {
        $candidates = Candidate::orderBy('last_name')->paginate(15);

        return view('recruitment.candidates.index', compact('candidates'));
    }

    public function create()
    {
        return view('recruitment.candidates.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:candidates,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'source' => ['nullable', 'string', 'max:100'],
            'current_company' => ['nullable', 'string', 'max:255'],
            'current_title' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
        ]);
        $candidate = Candidate::create($data);
        $this->audit->log('candidate.created', Candidate::class, $candidate->id);

        return redirect()->route('candidates.index')->with('status', 'Candidate created.');
    }

    public function show(Candidate $candidate)
    {
        $candidate->load('applications.posting', 'applications.requisition');

        return view('recruitment.candidates.show', compact('candidate'));
    }

    public function edit(Candidate $candidate)
    {
        return view('recruitment.candidates.edit', compact('candidate'));
    }

    public function update(Request $request, Candidate $candidate)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:candidates,email,'.$candidate->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'source' => ['nullable', 'string', 'max:100'],
            'current_company' => ['nullable', 'string', 'max:255'],
            'current_title' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
        ]);
        $candidate->update($data);
        $this->audit->log('candidate.updated', Candidate::class, $candidate->id);

        return redirect()->route('candidates.index')->with('status', 'Candidate updated.');
    }

    public function destroy(Candidate $candidate)
    {
        $candidate->delete();
        $this->audit->log('candidate.deleted', Candidate::class, $candidate->id);

        return redirect()->route('candidates.index')->with('status', 'Candidate deleted.');
    }
}
