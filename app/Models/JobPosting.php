<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobPosting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'job_requisition_id', 'title', 'slug', 'description', 'requirements',
        'location', 'status', 'published_at', 'closed_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function requisition()
    {
        return $this->belongsTo(JobRequisition::class, 'job_requisition_id');
    }

    public function applications()
    {
        return $this->hasMany(CandidateApplication::class);
    }
}
