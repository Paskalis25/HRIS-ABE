<?php

namespace App\Http\Controllers;

use App\Models\BenefitPolicy;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class BenefitPolicyController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index()
    {
        $policies = BenefitPolicy::orderBy('name')->paginate(15);

        return view('benefits.policies.index', compact('policies'));
    }

    public function create()
    {
        return view('benefits.policies.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'eligibility_rules' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);
        BenefitPolicy::create($data);
        $this->audit->log('benefit_policy.created', BenefitPolicy::class);

        return redirect()->route('benefit-policies.index')->with('status', 'Kebijakan benefit dibuat.');
    }

    public function show(BenefitPolicy $benefitPolicy)
    {
        return view('benefits.policies.show', compact('benefitPolicy'));
    }

    public function edit(BenefitPolicy $benefitPolicy)
    {
        return view('benefits.policies.edit', compact('benefitPolicy'));
    }

    public function update(Request $request, BenefitPolicy $benefitPolicy)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'eligibility_rules' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);
        $benefitPolicy->update($data);
        $this->audit->log('benefit_policy.updated', BenefitPolicy::class, $benefitPolicy->id);

        return redirect()->route('benefit-policies.index')->with('status', 'Kebijakan benefit diperbarui.');
    }

    public function destroy(BenefitPolicy $benefitPolicy)
    {
        $benefitPolicy->delete();
        $this->audit->log('benefit_policy.deleted', BenefitPolicy::class, $benefitPolicy->id);

        return redirect()->route('benefit-policies.index')->with('status', 'Kebijakan benefit dihapus.');
    }
}
