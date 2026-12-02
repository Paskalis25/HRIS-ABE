<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillAssessment extends Model
{
    use HasFactory;

    protected $fillable = ['employee_id', 'skill_id', 'assessed_by', 'score', 'notes', 'assessed_at'];

    protected $casts = ['score' => 'decimal:2', 'assessed_at' => 'datetime'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }
}
