<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OnboardingCase extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id', 'candidate_application_id', 'job_requisition_id', 'status',
        'start_date', 'target_completion_date', 'completed_at', 'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'target_completion_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function candidateApplication()
    {
        return $this->belongsTo(CandidateApplication::class);
    }

    public function jobRequisition()
    {
        return $this->belongsTo(JobRequisition::class);
    }

    public function tasks()
    {
        return $this->hasMany(OnboardingTask::class);
    }

    public function documents()
    {
        return $this->hasMany(OnboardingDocument::class);
    }

    public function offerApprovals()
    {
        return $this->hasMany(OfferApproval::class);
    }

    public function readiness(): array
    {
        $tasksTotal = $this->tasks()->count();
        $tasksDone = $this->tasks()->where('status', 'done')->count();
        $docsRequired = $this->documents()->where('required', true)->count();
        $docsComplete = $this->documents()
            ->where('required', true)
            ->whereIn('status', ['signed', 'received'])
            ->count();
        $offersTotal = $this->offerApprovals()->count();
        $offersApproved = $this->offerApprovals()->where('status', 'approved')->count();

        return [
            'tasks_total' => $tasksTotal,
            'tasks_done' => $tasksDone,
            'documents_required' => $docsRequired,
            'documents_complete' => $docsComplete,
            'offers_total' => $offersTotal,
            'offers_approved' => $offersApproved,
            'is_ready' => $tasksTotal > 0
                && $tasksDone === $tasksTotal
                && $docsRequired > 0
                && $docsComplete === $docsRequired
                && $offersTotal > 0
                && $offersApproved === $offersTotal,
        ];
    }
}
