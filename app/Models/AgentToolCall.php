<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentToolCall extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_run_id', 'tool_name', 'sanitized_input',
        'sanitized_output', 'status', 'idempotency_key',
    ];

    protected $casts = [
        'sanitized_input' => 'array',
        'sanitized_output' => 'array',
    ];

    public function run()
    {
        return $this->belongsTo(AgentRun::class, 'agent_run_id');
    }
}
