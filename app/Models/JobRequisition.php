<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobRequisition extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'department_id', 'position_id', 'requested_by', 'hiring_manager_id',
        'status', 'headcount', 'employment_type', 'salary_range', 'description', 'requirements',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function hiringManager()
    {
        return $this->belongsTo(Employee::class, 'hiring_manager_id');
    }

    public function postings()
    {
        return $this->hasMany(JobPosting::class);
    }
}
