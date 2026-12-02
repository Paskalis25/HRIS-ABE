<?php

namespace App\Http\Controllers;

use App\Models\LearningCourse;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class LearningCourseController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index()
    {
        $courses = LearningCourse::orderBy('title')->paginate(15);

        return view('learning.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('learning.courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:learning_courses,code'],
            'provider' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'duration_hours' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,archived'],
        ]);
        LearningCourse::create($data);
        $this->audit->log('learning_course.created', LearningCourse::class);

        return redirect()->route('learning-courses.index')->with('status', 'Kursus dibuat.');
    }

    public function show(LearningCourse $learningCourse)
    {
        return view('learning.courses.show', compact('learningCourse'));
    }

    public function edit(LearningCourse $learningCourse)
    {
        return view('learning.courses.edit', compact('learningCourse'));
    }

    public function update(Request $request, LearningCourse $learningCourse)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:learning_courses,code,'.$learningCourse->id],
            'provider' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'duration_hours' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,archived'],
        ]);
        $learningCourse->update($data);
        $this->audit->log('learning_course.updated', LearningCourse::class, $learningCourse->id);

        return redirect()->route('learning-courses.index')->with('status', 'Kursus diperbarui.');
    }

    public function destroy(LearningCourse $learningCourse)
    {
        $learningCourse->delete();
        $this->audit->log('learning_course.deleted', LearningCourse::class, $learningCourse->id);

        return redirect()->route('learning-courses.index')->with('status', 'Kursus dihapus.');
    }
}
