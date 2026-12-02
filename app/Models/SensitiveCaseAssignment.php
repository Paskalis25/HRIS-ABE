<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensitiveCaseAssignment extends Model
{
    use HasFactory;

    protected $fillable = ['sensitive_case_id', 'user_id', 'role', 'assigned_by'];

    public function case()
    {
        return $this->belongsTo(SensitiveCase::class, 'sensitive_case_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
