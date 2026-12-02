<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_run_id', 'action', 'payload', 'status',
        'approver_id', 'decided_at', 'reason',
    ];

    protected $casts = [
        'payload' => 'array',
        'decided_at' => 'datetime',
    ];

    public function run()
    {
        return $this->belongsTo(AgentRun::class, 'agent_run_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
