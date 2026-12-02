<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HelpdeskTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'helpdesk_conversation_id', 'created_by', 'assigned_to',
        'subject', 'description', 'status', 'priority',
    ];

    public function conversation()
    {
        return $this->belongsTo(HelpdeskConversation::class, 'helpdesk_conversation_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function escalations()
    {
        return $this->hasMany(HelpdeskEscalation::class, 'helpdesk_ticket_id');
    }
}
