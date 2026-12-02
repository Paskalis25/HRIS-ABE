<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CandidateApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'candidate_id', 'job_posting_id', 'job_requisition_id', 'stage', 'status',
        'screening_score', 'screening_notes', 'shortlist_approved_by', 'shortlist_approved_at',
    ];

    protected $casts = [
        'shortlist_approved_at' => 'datetime',
    ];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function posting()
    {
        return $this->belongsTo(JobPosting::class, 'job_posting_id');
    }

    public function requisition()
    {
        return $this->belongsTo(JobRequisition::class, 'job_requisition_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'shortlist_approved_by');
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class, 'candidate_application_id');
    }
}
