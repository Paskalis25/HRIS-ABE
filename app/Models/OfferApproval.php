<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfferApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'onboarding_case_id', 'document_name', 'status', 'approved_by', 'approved_at', 'notes',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function case()
    {
        return $this->belongsTo(OnboardingCase::class, 'onboarding_case_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
