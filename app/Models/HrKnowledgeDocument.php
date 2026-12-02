<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HrKnowledgeDocument extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'hr_knowledge_documents';

    protected $fillable = [
        'title', 'slug', 'content', 'version', 'status', 'access_level',
        'category', 'created_by', 'published_at',
    ];

    protected $casts = ['published_at' => 'datetime'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function chunks()
    {
        return $this->hasMany(HrKnowledgeChunk::class, 'hr_knowledge_document_id');
    }
}
