<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LearningCourse extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'code', 'provider', 'category', 'duration_hours', 'description', 'status',
    ];

    public function recommendations()
    {
        return $this->hasMany(LearningRecommendation::class);
    }

    public function assignments()
    {
        return $this->hasMany(LearningAssignment::class);
    }
}
