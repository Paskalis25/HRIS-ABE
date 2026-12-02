<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeChangeRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'requester_id', 'field', 'old_value', 'new_value',
        'status', 'approver_id', 'decided_at', 'reason',
    ];

    protected $casts = ['decided_at' => 'datetime'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
