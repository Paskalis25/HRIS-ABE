<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HelpdeskEscalation extends Model
{
    use HasFactory;

    protected $fillable = [
        'helpdesk_ticket_id', 'escalated_by', 'escalated_to', 'reason', 'status',
    ];

    public function ticket()
    {
        return $this->belongsTo(HelpdeskTicket::class, 'helpdesk_ticket_id');
    }

    public function escalator()
    {
        return $this->belongsTo(User::class, 'escalated_by');
    }

    public function target()
    {
        return $this->belongsTo(User::class, 'escalated_to');
    }
}
