<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LearningRecommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'learning_course_id', 'skill_id', 'reason', 'score', 'status',
    ];

    protected $casts = ['score' => 'decimal:2'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function course()
    {
        return $this->belongsTo(LearningCourse::class, 'learning_course_id');
    }

    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }
}
