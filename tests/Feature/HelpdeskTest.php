<?php

namespace Tests\Feature;

use App\Models\HrKnowledgeDocument;
use App\Models\User;
use App\Services\KnowledgeRetrievalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class HelpdeskTest extends TestCase
{
    use RefreshDatabase;

    public function test_confidential_document_is_not_retrieved_by_regular_user(): void
    {
        $user = User::factory()->create();
        $document = HrKnowledgeDocument::create([
            'title' => 'Kebijakan Rahasia',
            'slug' => 'kebijakan-rahasia',
            'content' => 'informasirahasiakhusus',
            'version' => '1.0',
            'status' => 'active',
            'access_level' => 'confidential',
        ]);
        app(KnowledgeRetrievalService::class)->syncChunks($document);

        $this->actingAs($user)
            ->post(route('helpdesk.conversations.ask'), ['question' => 'informasirahasiakhusus'])
            ->assertRedirect();

        $this->assertDatabaseCount('helpdesk_tickets', 1);
        $this->assertDatabaseCount('helpdesk_escalations', 1);
        $this->assertDatabaseMissing('helpdesk_messages', [
            'sender_type' => 'agent',
            'content' => 'informasirahasiakhusus',
        ]);
    }

    public function test_active_public_document_is_retrieved_with_source(): void
    {
        $user = User::factory()->create();
        Permission::findOrCreate('helpdesk.manage', 'web');
        $manager = User::factory()->create();
        $manager->givePermissionTo('helpdesk.manage');
        $document = HrKnowledgeDocument::create([
            'title' => 'Kebijakan Cuti',
            'slug' => 'kebijakan-cuti',
            'content' => 'Karyawan berhak mendapatkan cuti tahunan dua belas hari.',
            'version' => '2.0',
            'status' => 'active',
            'access_level' => 'public',
        ]);
        app(KnowledgeRetrievalService::class)->syncChunks($document);

        $this->actingAs($user)
            ->post(route('helpdesk.conversations.ask'), ['question' => 'cuti tahunan'])
            ->assertRedirect();

        $this->assertDatabaseCount('helpdesk_tickets', 0);
        $this->assertDatabaseHas('helpdesk_messages', ['sender_type' => 'agent']);
        $this->assertDatabaseCount('hr_knowledge_chunks', 1);
    }
}
