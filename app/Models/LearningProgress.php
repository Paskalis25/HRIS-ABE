<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LearningProgress extends Model
{
    use HasFactory;

    protected $fillable = ['learning_assignment_id', 'progress_percent', 'status', 'completed_at'];

    protected $casts = ['completed_at' => 'datetime'];

    public function assignment()
    {
        return $this->belongsTo(LearningAssignment::class, 'learning_assignment_id');
    }
}
