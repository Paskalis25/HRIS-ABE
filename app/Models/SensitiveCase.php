<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensitiveCase extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'reporter_id', 'anonymous', 'category', 'subject',
        'description', 'classification', 'status',
    ];

    protected $casts = ['anonymous' => 'boolean'];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function assignments()
    {
        return $this->hasMany(SensitiveCaseAssignment::class);
    }

    public function notes()
    {
        return $this->hasMany(SensitiveCaseNote::class);
    }

    public function events()
    {
        return $this->hasMany(SensitiveCaseEvent::class);
    }
}
