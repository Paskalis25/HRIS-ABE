<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HelpdeskConversation extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'title', 'channel', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(HelpdeskMessage::class, 'helpdesk_conversation_id');
    }

    public function tickets()
    {
        return $this->hasMany(HelpdeskTicket::class, 'helpdesk_conversation_id');
    }
}
