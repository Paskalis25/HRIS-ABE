<?php

namespace App\Services;

use App\Models\HelpdeskConversation;
use App\Models\HelpdeskEscalation;
use App\Models\HelpdeskMessage;
use App\Models\HelpdeskTicket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class HelpdeskService
{
    public function __construct(private KnowledgeRetrievalService $retrieval) {}

    public function ask(User $user, string $question, string $channel = 'web'): HelpdeskConversation
    {
        return DB::transaction(function () use ($user, $question, $channel) {
            $conversation = HelpdeskConversation::create([
                'user_id' => $user->id,
                'title' => (string) \Str::limit($question, 80),
                'channel' => $channel,
                'status' => 'open',
            ]);

            HelpdeskMessage::create([
                'helpdesk_conversation_id' => $conversation->id,
                'sender_type' => 'user',
                'sender_id' => $user->id,
                'content' => $question,
            ]);

            $chunks = $this->retrieval->search($question, $user);
            if ($chunks->isEmpty()) {
                $ticket = HelpdeskTicket::create([
                    'helpdesk_conversation_id' => $conversation->id,
                    'created_by' => $user->id,
                    'subject' => (string) \Str::limit($question, 120),
                    'description' => $question,
                    'status' => 'open',
                ]);
                $target = Permission::where('name', 'helpdesk.manage')->exists()
                    ? User::permission('helpdesk.manage')->first()
                    : User::whereHas('roles', fn ($query) => $query->where('name', 'superadmin'))->first();
                HelpdeskEscalation::create([
                    'helpdesk_ticket_id' => $ticket->id,
                    'escalated_by' => $user->id,
                    'escalated_to' => $target?->id,
                    'reason' => 'Tidak ada sumber pengetahuan yang sesuai',
                    'status' => 'pending',
                ]);

                $answer = 'Pertanyaan ini belum dapat dijawab dari kebijakan yang tersedia. Pertanyaan telah diteruskan ke tim HR.';
                $sources = [];
            } else {
                $lines = [];
                $sources = [];
                foreach ($chunks as $chunk) {
                    $lines[] = $chunk->content;
                    $sources[] = [
                        'document' => $chunk->document?->title,
                        'version' => $chunk->document?->version,
                        'chunk_id' => $chunk->id,
                    ];
                }
                $answer = "Berdasarkan dokumen kebijakan aktif:\n\n".implode("\n\n", $lines)
                    ."\n\nSumber: ".collect($sources)->pluck('document')->implode(', ');
            }

            HelpdeskMessage::create([
                'helpdesk_conversation_id' => $conversation->id,
                'sender_type' => 'agent',
                'sender_id' => null,
                'content' => $answer,
                'sources' => $sources,
            ]);

            return $conversation->load('messages', 'tickets.escalations');
        });
    }
}
