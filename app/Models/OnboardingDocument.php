<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OnboardingDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'onboarding_case_id', 'name', 'type', 'required', 'status', 'sent_at', 'signed_at', 'media_id',
    ];

    protected $casts = [
        'required' => 'boolean',
        'sent_at' => 'datetime',
        'signed_at' => 'datetime',
    ];

    public function case()
    {
        return $this->belongsTo(OnboardingCase::class, 'onboarding_case_id');
    }
}
