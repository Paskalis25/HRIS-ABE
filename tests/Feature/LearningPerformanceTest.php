<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\EmployeeSkill;
use App\Models\LearningCourse;
use App\Models\LearningRecommendation;
use App\Models\PerformanceCycle;
use App\Models\PerformanceReview;
use App\Models\Skill;
use App\Models\User;
use App\Services\HR\LearningRecommendationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class LearningPerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_recommendation_has_reason_linked_to_skill_gap(): void
    {
        $employee = Employee::factory()->create();
        $skill = Skill::create(['name' => 'Laravel', 'code' => 'LARAVEL', 'category' => 'Teknologi']);
        EmployeeSkill::create([
            'employee_id' => $employee->id,
            'skill_id' => $skill->id,
            'level' => 1,
            'years_experience' => 0.5,
        ]);
        LearningCourse::create([
            'title' => 'Laravel Dasar',
            'code' => 'LAR-DASAR',
            'category' => 'Teknologi',
            'duration_hours' => 10,
            'status' => 'active',
        ]);

        $count = app(LearningRecommendationService::class)->generate($employee);

        $this->assertSame(1, $count);
        $this->assertDatabaseHas('learning_recommendations', [
            'employee_id' => $employee->id,
            'skill_id' => $skill->id,
        ]);
        $this->assertStringContainsString('Laravel', LearningRecommendation::first()->reason);
    }

    public function test_review_is_not_final_before_manager_approval(): void
    {
        $employee = Employee::factory()->create();
        $approver = User::factory()->create();
        Permission::findOrCreate('performance.approve', 'web');
        $approver->givePermissionTo('performance.approve');
        $cycle = PerformanceCycle::create([
            'name' => '2026 H1', 'start_date' => now(), 'end_date' => now()->addMonth(), 'status' => 'active',
        ]);
        $review = PerformanceReview::create([
            'performance_cycle_id' => $cycle->id,
            'employee_id' => $employee->id,
            'draft_content' => 'Draf penilaian',
            'status' => 'draft',
        ]);

        $this->actingAs($approver)
            ->patch(route('performance.reviews.submit', $review))
            ->assertSessionHas('status');

        $this->assertNull($review->fresh()->final_content);
        $this->assertSame('submitted', $review->fresh()->status);
        $approval = $review->approvals()->firstOrFail();

        $this->actingAs($approver)
            ->patch(route('performance-review-approvals.decide', $approval), ['status' => 'approved'])
            ->assertSessionHas('status');

        $this->assertSame('approved', $review->fresh()->status);
        $this->assertSame('Draf penilaian', $review->fresh()->final_content);
    }

    public function test_employee_cannot_view_other_review(): void
    {
        $user = User::factory()->create();
        $userEmployee = Employee::factory()->create(['user_id' => $user->id]);
        $other = Employee::factory()->create();
        $cycle = PerformanceCycle::create([
            'name' => '2026 H1', 'start_date' => now(), 'end_date' => now()->addMonth(), 'status' => 'active',
        ]);
        $review = PerformanceReview::create([
            'performance_cycle_id' => $cycle->id,
            'employee_id' => $other->id,
            'draft_content' => 'Rahasia',
            'status' => 'draft',
        ]);

        $this->actingAs($user)->get(route('performance.reviews.show', $review))->assertForbidden();
    }
}
