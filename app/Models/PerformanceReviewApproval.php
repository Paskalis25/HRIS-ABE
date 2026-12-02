<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceReviewApproval extends Model
{
    use HasFactory;

    protected $fillable = ['performance_review_id', 'approver_id', 'status', 'notes', 'decided_at'];

    protected $casts = ['decided_at' => 'datetime'];

    public function review()
    {
        return $this->belongsTo(PerformanceReview::class, 'performance_review_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
