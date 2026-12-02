<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentRun extends Model
{
    use HasFactory;

    protected $fillable = [
        'initiated_by', 'agent_type', 'goal', 'status', 'context', 'summary',
        'started_at', 'finished_at', 'error', 'idempotency_key', 'provider',
        'prompt_tokens', 'completion_tokens', 'cost_estimate',
    ];

    protected $casts = [
        'context' => 'array',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'cost_estimate' => 'decimal:6',
    ];

    public function initiator()
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }

    public function steps()
    {
        return $this->hasMany(AgentStep::class);
    }

    public function toolCalls()
    {
        return $this->hasMany(AgentToolCall::class);
    }

    public function approvals()
    {
        return $this->hasMany(AgentApproval::class);
    }

    public function knowledgeSources()
    {
        return $this->hasMany(AgentKnowledgeSource::class);
    }
}
