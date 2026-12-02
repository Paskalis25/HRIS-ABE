<?php

namespace App\Http\Controllers;

use App\Models\HrKnowledgeDocument;
use App\Services\AuditLogger;
use App\Services\KnowledgeRetrievalService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HrKnowledgeDocumentController extends Controller
{
    public function __construct(
        private AuditLogger $audit,
        private KnowledgeRetrievalService $retrieval,
    ) {}

    private function authorizeManage(): void
    {
        abort_unless(auth()->user()?->canAny(['knowledge.manage', 'helpdesk.manage']), 403);
    }

    public function index()
    {
        $this->authorizeManage();
        $documents = HrKnowledgeDocument::orderByDesc('created_at')->paginate(15);

        return view('knowledge.documents.index', compact('documents'));
    }

    public function create()
    {
        $this->authorizeManage();

        return view('knowledge.documents.create');
    }

    public function store(Request $request)
    {
        $this->authorizeManage();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'version' => ['required', 'string', 'max:20'],
            'status' => ['required', 'in:draft,active,archived'],
            'access_level' => ['required', 'in:public,internal,confidential,highly_sensitive'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);
        $data['slug'] = Str::slug($data['title']).'-'.Str::random(6);
        $data['created_by'] = auth()->id();
        if ($data['status'] === 'active') {
            $data['published_at'] = now();
        }
        $document = HrKnowledgeDocument::create($data);
        $this->retrieval->syncChunks($document);
        $this->audit->log('knowledge_document.created', HrKnowledgeDocument::class, $document->id, [
            'access_level' => $document->access_level,
            'status' => $document->status,
        ]);

        return redirect()->route('knowledge-documents.show', $document)->with('status', 'Dokumen dibuat.');
    }

    public function show(HrKnowledgeDocument $hrKnowledgeDocument)
    {
        $this->authorizeManage();
        $hrKnowledgeDocument->load('chunks', 'creator');

        return view('knowledge.documents.show', compact('hrKnowledgeDocument'));
    }

    public function edit(HrKnowledgeDocument $hrKnowledgeDocument)
    {
        $this->authorizeManage();

        return view('knowledge.documents.edit', compact('hrKnowledgeDocument'));
    }

    public function update(Request $request, HrKnowledgeDocument $hrKnowledgeDocument)
    {
        $this->authorizeManage();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'version' => ['required', 'string', 'max:20'],
            'status' => ['required', 'in:draft,active,archived'],
            'access_level' => ['required', 'in:public,internal,confidential,highly_sensitive'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);
        if ($data['status'] === 'active' && ! $hrKnowledgeDocument->published_at) {
            $data['published_at'] = now();
        }
        $hrKnowledgeDocument->update($data);
        $this->retrieval->syncChunks($hrKnowledgeDocument);
        $this->audit->log('knowledge_document.updated', HrKnowledgeDocument::class, $hrKnowledgeDocument->id);

        return redirect()->route('knowledge-documents.show', $hrKnowledgeDocument)->with('status', 'Dokumen diperbarui.');
    }

    public function destroy(HrKnowledgeDocument $hrKnowledgeDocument)
    {
        $this->authorizeManage();
        $hrKnowledgeDocument->delete();
        $this->audit->log('knowledge_document.deleted', HrKnowledgeDocument::class, $hrKnowledgeDocument->id);

        return redirect()->route('knowledge-documents.index')->with('status', 'Dokumen dihapus.');
    }
}
