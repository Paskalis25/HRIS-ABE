<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensitiveCaseEvent extends Model
{
    use HasFactory;

    protected $fillable = ['sensitive_case_id', 'actor_id', 'event', 'metadata'];

    protected $casts = ['metadata' => 'array'];

    public function case()
    {
        return $this->belongsTo(SensitiveCase::class, 'sensitive_case_id');
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
