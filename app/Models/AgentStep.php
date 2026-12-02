<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_run_id', 'step_index', 'tool_name', 'status',
        'input', 'output', 'duration_ms', 'error',
    ];

    protected $casts = [
        'input' => 'array',
        'output' => 'array',
    ];

    public function run()
    {
        return $this->belongsTo(AgentRun::class, 'agent_run_id');
    }
}
