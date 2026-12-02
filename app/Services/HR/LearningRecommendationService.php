<?php

namespace App\Services\HR;

use App\Models\Employee;
use App\Models\EmployeeSkill;
use App\Models\LearningCourse;
use App\Models\SkillAssessment;
use Illuminate\Support\Facades\DB;

class LearningRecommendationService
{
    public function generate(Employee $employee): int
    {
        $gaps = EmployeeSkill::where('employee_id', $employee->id)
            ->where('level', '<', 3)
            ->with('skill')
            ->get();

        if ($gaps->isEmpty()) {
            $gaps = SkillAssessment::where('employee_id', $employee->id)
                ->where('score', '<', 60)
                ->with('skill')
                ->get()
                ->map(fn ($assessment) => (object) [
                    'skill_id' => $assessment->skill_id,
                    'skill' => $assessment->skill,
                ]);
        }

        $created = 0;
        foreach ($gaps as $gap) {
            $courses = LearningCourse::where('status', 'active')
                ->where(function ($query) use ($gap) {
                    $query->where('category', $gap->skill?->category)
                        ->orWhere('title', 'like', '%'.($gap->skill?->name ?? '').'%');
                })
                ->limit(2)
                ->get();

            foreach ($courses as $course) {
                DB::table('learning_recommendations')->insertOrIgnore([
                    'employee_id' => $employee->id,
                    'learning_course_id' => $course->id,
                    'skill_id' => $gap->skill_id,
                    'reason' => 'Rekomendasi berdasarkan kesenjangan skill: '.($gap->skill?->name ?? '-'),
                    'score' => 100 - ($gap->level ?? 0) * 10,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $created++;
            }
        }

        return $created;
    }
}
