<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrKnowledgeChunk extends Model
{
    use HasFactory;

    protected $table = 'hr_knowledge_chunks';

    protected $fillable = ['hr_knowledge_document_id', 'chunk_index', 'content'];

    public function document()
    {
        return $this->belongsTo(HrKnowledgeDocument::class, 'hr_knowledge_document_id');
    }
}
