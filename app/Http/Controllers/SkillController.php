<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index()
    {
        $skills = Skill::orderBy('name')->paginate(15);

        return view('learning.skills.index', compact('skills'));
    }

    public function create()
    {
        return view('learning.skills.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:skills,code'],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);
        Skill::create($data);
        $this->audit->log('skill.created', Skill::class);

        return redirect()->route('skills.index')->with('status', 'Skill dibuat.');
    }

    public function show(Skill $skill)
    {
        return view('learning.skills.show', compact('skill'));
    }

    public function edit(Skill $skill)
    {
        return view('learning.skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:skills,code,'.$skill->id],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);
        $skill->update($data);
        $this->audit->log('skill.updated', Skill::class, $skill->id);

        return redirect()->route('skills.index')->with('status', 'Skill diperbarui.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        $this->audit->log('skill.deleted', Skill::class, $skill->id);

        return redirect()->route('skills.index')->with('status', 'Skill dihapus.');
    }
}
