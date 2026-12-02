<?php

use App\Http\Controllers\AgentRunController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BenefitPolicyController;
use App\Http\Controllers\CandidateApplicationController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\HelpdeskController;
use App\Http\Controllers\HelpdeskTicketController;
use App\Http\Controllers\HrDataController;
use App\Http\Controllers\HrKnowledgeDocumentController;
use App\Http\Controllers\IntegrationConnectionController;
use App\Http\Controllers\JobRequisitionController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\LearningCourseController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\OnboardingCaseController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SensitiveCaseController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('webhooks/teams', [WebhookController::class, 'teams'])->middleware('throttle:60,1')->name('webhooks.teams');
Route::post('webhooks/slack', [WebhookController::class, 'slack'])->middleware('throttle:60,1')->name('webhooks.slack');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('departments', DepartmentController::class);
    Route::resource('positions', PositionController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('onboarding-cases', OnboardingCaseController::class);
    Route::post('onboarding-cases/{onboardingCase}/tasks', [OnboardingCaseController::class, 'storeTask'])->name('onboarding-cases.tasks.store');
    Route::patch('onboarding-tasks/{task}', [OnboardingCaseController::class, 'updateTask'])->name('onboarding-tasks.update');
    Route::post('onboarding-cases/{onboardingCase}/documents', [OnboardingCaseController::class, 'storeDocument'])->name('onboarding-cases.documents.store');
    Route::patch('onboarding-documents/{document}', [OnboardingCaseController::class, 'updateDocument'])->name('onboarding-documents.update');
    Route::post('onboarding-cases/{onboardingCase}/offer-approvals', [OnboardingCaseController::class, 'requestOfferApproval'])->name('onboarding-cases.offer-approvals.store');
    Route::patch('offer-approvals/{approval}', [OnboardingCaseController::class, 'decideOfferApproval'])->name('offer-approvals.update');

    Route::resource('leave-requests', LeaveRequestController::class);
    Route::patch('leave-requests/{leaveRequest}/decide', [LeaveRequestController::class, 'decide'])->name('leave-requests.decide');
    Route::patch('leave-requests/{leaveRequest}/cancel', [LeaveRequestController::class, 'cancel'])->name('leave-requests.cancel');
    Route::resource('leave-types', LeaveTypeController::class);
    Route::resource('benefit-policies', BenefitPolicyController::class);

    Route::get('payroll/periods', [PayrollController::class, 'periods'])->name('payroll.periods.index');
    Route::get('payroll/periods/{payrollPeriod}', [PayrollController::class, 'showPeriod'])->name('payroll.periods.show');
    Route::get('payroll/records/{payrollRecord}', [PayrollController::class, 'showRecord'])->name('payroll.records.show');

    Route::resource('skills', SkillController::class);
    Route::resource('learning-courses', LearningCourseController::class);
    Route::get('learning', [LearningController::class, 'index'])->name('learning.dashboard');
    Route::post('learning/recommendations/generate', [LearningController::class, 'generate'])->name('learning.recommendations.generate');
    Route::post('learning/assign', [LearningController::class, 'assign'])->name('learning.assign');
    Route::patch('learning-assignments/{learningAssignment}/progress', [LearningController::class, 'updateProgress'])->name('learning.progress.update');

    Route::get('performance/cycles', [PerformanceController::class, 'cycles'])->name('performance.cycles.index');
    Route::get('performance/cycles/create', [PerformanceController::class, 'createCycle'])->name('performance.cycles.create');
    Route::post('performance/cycles', [PerformanceController::class, 'storeCycle'])->name('performance.cycles.store');
    Route::get('performance/cycles/{performanceCycle}', [PerformanceController::class, 'showCycle'])->name('performance.cycles.show');
    Route::post('performance/cycles/{performanceCycle}/goals', [PerformanceController::class, 'storeGoal'])->name('performance.goals.store');
    Route::post('performance/cycles/{performanceCycle}/feedback', [PerformanceController::class, 'storeFeedback'])->name('performance.feedback.store');
    Route::get('performance/reviews', [PerformanceController::class, 'reviews'])->name('performance.reviews.index');
    Route::get('performance/cycles/{performanceCycle}/reviews/create', [PerformanceController::class, 'createReview'])->name('performance.reviews.create');
    Route::post('performance/cycles/{performanceCycle}/reviews', [PerformanceController::class, 'storeReview'])->name('performance.reviews.store');
    Route::get('performance/reviews/{performanceReview}', [PerformanceController::class, 'showReview'])->name('performance.reviews.show');
    Route::patch('performance/reviews/{performanceReview}/draft', [PerformanceController::class, 'updateDraft'])->name('performance.reviews.draft');
    Route::patch('performance/reviews/{performanceReview}/submit', [PerformanceController::class, 'submit'])->name('performance.reviews.submit');
    Route::patch('performance-review-approvals/{approval}/decide', [PerformanceController::class, 'approve'])->name('performance-review-approvals.decide');

    Route::get('hr-data/discrepancies', [HrDataController::class, 'discrepancies'])->name('hr-data.discrepancies');
    Route::post('hr-data/detect', [HrDataController::class, 'detect'])->name('hr-data.detect');
    Route::patch('hr-data/discrepancies/{discrepancy}/resolve', [HrDataController::class, 'resolve'])->name('hr-data.discrepancies.resolve');
    Route::get('hr-data/change-requests', [HrDataController::class, 'changeRequests'])->name('hr-data.change-requests');
    Route::get('hr-data/change-requests/create', [HrDataController::class, 'createChangeRequest'])->name('hr-data.change-requests.create');
    Route::post('hr-data/change-requests', [HrDataController::class, 'storeChangeRequest'])->name('hr-data.change-requests.store');
    Route::patch('hr-data/change-requests/{changeRequest}/decide', [HrDataController::class, 'decideChange'])->name('hr-data.change-requests.decide');

    Route::resource('sensitive-cases', SensitiveCaseController::class);
    Route::post('sensitive-cases/{sensitiveCase}/assign', [SensitiveCaseController::class, 'assign'])->name('sensitive-cases.assign');
    Route::post('sensitive-cases/{sensitiveCase}/notes', [SensitiveCaseController::class, 'addNote'])->name('sensitive-cases.notes');
    Route::patch('sensitive-cases/{sensitiveCase}/status', [SensitiveCaseController::class, 'changeStatus'])->name('sensitive-cases.status');

    Route::resource('agent-runs', AgentRunController::class);
    Route::patch('agent-approvals/{approval}/decide', [AgentRunController::class, 'decide'])->name('agent-approvals.decide');

    Route::get('helpdesk', [HelpdeskController::class, 'index'])->name('helpdesk.conversations.index');
    Route::get('helpdesk/ask', [HelpdeskController::class, 'create'])->name('helpdesk.conversations.create');
    Route::post('helpdesk/ask', [HelpdeskController::class, 'ask'])->name('helpdesk.conversations.ask');
    Route::get('helpdesk/conversations/{helpdeskConversation}', [HelpdeskController::class, 'show'])->name('helpdesk.conversations.show');
    Route::resource('helpdesk-tickets', HelpdeskTicketController::class);
    Route::patch('helpdesk-tickets/{helpdeskTicket}/assign', [HelpdeskTicketController::class, 'assign'])->name('helpdesk-tickets.assign');
    Route::patch('helpdesk-tickets/{helpdeskTicket}/resolve', [HelpdeskTicketController::class, 'resolve'])->name('helpdesk-tickets.resolve');
    Route::resource('knowledge-documents', HrKnowledgeDocumentController::class);

    Route::resource('job-requisitions', JobRequisitionController::class);
    Route::resource('candidates', CandidateController::class);
    Route::resource('candidate-applications', CandidateApplicationController::class)->parameters(['candidate-applications' => 'candidateApplication']);
    Route::patch('candidate-applications/{candidateApplication}/stage', [CandidateApplicationController::class, 'updateStage'])->name('candidate-applications.stage');
    Route::patch('candidate-applications/{candidateApplication}/approve-shortlist', [CandidateApplicationController::class, 'approveShortlist'])->name('candidate-applications.approve-shortlist');

    Route::middleware('permission:audit.view')->group(function () {
        Route::resource('audit-logs', AuditLogController::class)->only(['index', 'show']);
        Route::get('monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
        Route::post('monitoring/retry', [MonitoringController::class, 'retry'])->name('monitoring.retry');
        Route::post('monitoring/delete', [MonitoringController::class, 'delete'])->name('monitoring.delete');
        Route::post('monitoring/prune', [MonitoringController::class, 'prune'])->name('monitoring.prune');
    });

    Route::get('guides', [GuideController::class, 'index'])->name('guides.index');
    Route::get('guides/{slug}', [GuideController::class, 'show'])->name('guides.show');

    Route::middleware('permission:integrations.manage')->group(function () {
        Route::resource('integrations', IntegrationConnectionController::class);
        Route::post('integrations/{integration}/test', [IntegrationConnectionController::class, 'testConnection'])->name('integrations.test');
        Route::post('integrations/{integration}/rotate', [IntegrationConnectionController::class, 'rotate'])->name('integrations.rotate');
        Route::post('integrations/{integration}/revoke', [IntegrationConnectionController::class, 'revoke'])->name('integrations.revoke');
    });

    Route::middleware('role:superadmin')->group(function () {
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    });
});

require __DIR__.'/auth.php';
