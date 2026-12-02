<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HelpdeskMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'helpdesk_conversation_id', 'sender_type', 'sender_id', 'content', 'sources',
    ];

    protected $casts = ['sources' => 'array'];

    public function conversation()
    {
        return $this->belongsTo(HelpdeskConversation::class, 'helpdesk_conversation_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
