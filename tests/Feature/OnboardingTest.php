<?php

namespace Tests\Feature;

use App\Jobs\SendOnboardingReminder;
use App\Models\Employee;
use App\Models\OfferApproval;
use App\Models\OnboardingCase;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_offer_document_cannot_be_sent_before_approval(): void
    {
        $employee = Employee::factory()->create();
        $case = OnboardingCase::create([
            'employee_id' => $employee->id,
            'status' => 'in_progress',
        ]);

        $this->post(route('onboarding-cases.documents.store', $case), [
            'name' => 'Offer Letter',
            'type' => 'offer',
            'required' => 1,
            'status' => 'sent',
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('onboarding_documents', 0);

        OfferApproval::create([
            'onboarding_case_id' => $case->id,
            'document_name' => 'Offer Letter',
            'status' => 'approved',
        ]);

        $this->post(route('onboarding-cases.documents.store', $case), [
            'name' => 'Offer Letter',
            'type' => 'offer',
            'required' => 1,
            'status' => 'sent',
        ])->assertSessionHas('status');

        $this->assertDatabaseCount('onboarding_documents', 1);
    }

    public function test_case_cannot_be_completed_before_readiness(): void
    {
        $employee = Employee::factory()->create();
        $case = OnboardingCase::create([
            'employee_id' => $employee->id,
            'status' => 'in_progress',
        ]);

        $this->patch(route('onboarding-cases.update', $case), [
            'employee_id' => $employee->id,
            'status' => 'completed',
        ])->assertSessionHas('error');

        $this->assertDatabaseHas('onboarding_cases', [
            'id' => $case->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_reminder_job_is_idempotent(): void
    {
        $employee = Employee::factory()->create();
        $case = OnboardingCase::create([
            'employee_id' => $employee->id,
            'status' => 'in_progress',
        ]);

        $job = new SendOnboardingReminder($case->id, 'pending_task', 'test-key-1');
        $job->handle(app(AuditLogger::class));
        $job->handle(app(AuditLogger::class));

        $this->assertSame(1, DB::table('onboarding_reminders')->where('idempotency_key', 'test-key-1')->count());
    }
}
