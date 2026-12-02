<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceGoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'performance_cycle_id', 'employee_id', 'title', 'description',
        'target', 'achieved', 'status',
    ];

    public function cycle()
    {
        return $this->belongsTo(PerformanceCycle::class, 'performance_cycle_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
