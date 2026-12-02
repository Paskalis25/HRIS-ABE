<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrDataDiscrepancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'source_system', 'field', 'current_value',
        'conflicting_value', 'status', 'detected_at', 'resolved_by',
    ];

    protected $casts = ['detected_at' => 'datetime'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
