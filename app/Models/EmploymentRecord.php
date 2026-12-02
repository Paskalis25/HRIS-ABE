<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmploymentRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'event_type', 'effective_date',
        'old_department_id', 'new_department_id',
        'old_position_id', 'new_position_id',
        'old_manager_id', 'new_manager_id',
        'notes', 'created_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
