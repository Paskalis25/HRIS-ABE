<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensitiveCaseNote extends Model
{
    use HasFactory;

    protected $fillable = ['sensitive_case_id', 'author_id', 'content'];

    public function case()
    {
        return $this->belongsTo(SensitiveCase::class, 'sensitive_case_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
