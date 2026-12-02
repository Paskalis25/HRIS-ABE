<?php

namespace App\Services;

use App\Models\HrKnowledgeChunk;
use App\Models\HrKnowledgeDocument;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class KnowledgeRetrievalService
{
    public function allowedLevels(User $user): array
    {
        if ($user->can('knowledge.manage')) {
            return ['public', 'internal', 'confidential', 'highly_sensitive'];
        }
        if ($user->can('helpdesk.manage')) {
            return ['public', 'internal', 'confidential'];
        }

        return ['public', 'internal'];
    }

    public function syncChunks(HrKnowledgeDocument $document): void
    {
        $document->chunks()->delete();
        $parts = preg_split('/\n\s*\n/', trim($document->content)) ?: [];
        $buffer = '';
        $index = 0;
        foreach ($parts as $part) {
            if (strlen($buffer) > 0 && strlen($buffer) + strlen($part) > 1200) {
                $document->chunks()->create([
                    'chunk_index' => $index++,
                    'content' => trim($buffer),
                ]);
                $buffer = '';
            }
            $buffer .= $part."\n\n";
        }
        if (trim($buffer) !== '') {
            $document->chunks()->create([
                'chunk_index' => $index,
                'content' => trim($buffer),
            ]);
        }
    }

    public function search(string $question, User $user, int $limit = 3): Collection
    {
        $terms = preg_split('/\s+/', strtolower(trim($question))) ?: [];
        $terms = array_values(array_filter($terms, fn (string $term) => strlen($term) > 2));
        if ($terms === []) {
            return new Collection;
        }

        return HrKnowledgeChunk::query()
            ->join('hr_knowledge_documents', 'hr_knowledge_chunks.hr_knowledge_document_id', '=', 'hr_knowledge_documents.id')
            ->where('hr_knowledge_documents.status', 'active')
            ->whereIn('hr_knowledge_documents.access_level', $this->allowedLevels($user))
            ->where(function ($query) use ($terms) {
                foreach ($terms as $term) {
                    $query->orWhere('hr_knowledge_chunks.content', 'like', '%'.$term.'%')
                        ->orWhere('hr_knowledge_documents.title', 'like', '%'.$term.'%');
                }
            })
            ->select('hr_knowledge_chunks.*')
            ->with('document')
            ->limit($limit)
            ->get();
    }
}
