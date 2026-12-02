<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayslipDocument extends Model
{
    use HasFactory;

    protected $fillable = ['payroll_record_id', 'media_id', 'issued_at'];

    protected $casts = ['issued_at' => 'datetime'];

    public function record()
    {
        return $this->belongsTo(PayrollRecord::class, 'payroll_record_id');
    }
}
