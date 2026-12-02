<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentKnowledgeSource extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_run_id', 'document_id', 'chunk_id', 'source_title', 'version',
    ];

    public function run()
    {
        return $this->belongsTo(AgentRun::class, 'agent_run_id');
    }
}
