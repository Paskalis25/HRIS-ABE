<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LearningAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'learning_course_id', 'assigned_by', 'due_date', 'status',
    ];

    protected $casts = ['due_date' => 'date'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function course()
    {
        return $this->belongsTo(LearningCourse::class, 'learning_course_id');
    }

    public function progress()
    {
        return $this->hasOne(LearningProgress::class, 'learning_assignment_id');
    }
}
