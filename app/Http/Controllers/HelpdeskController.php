<?php

namespace App\Http\Controllers;

use App\Models\HelpdeskConversation;
use App\Services\AuditLogger;
use App\Services\HelpdeskService;
use Illuminate\Http\Request;

class HelpdeskController extends Controller
{
    public function __construct(
        private HelpdeskService $helpdesk,
        private AuditLogger $audit,
    ) {}

    public function index()
    {
        $conversations = HelpdeskConversation::where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('helpdesk.conversations.index', compact('conversations'));
    }

    public function create()
    {
        return view('helpdesk.conversations.create');
    }

    public function ask(Request $request)
    {
        $data = $request->validate(['question' => ['required', 'string', 'min:3']]);
        $conversation = $this->helpdesk->ask(auth()->user(), $data['question']);
        $this->audit->log('helpdesk.asked', HelpdeskConversation::class, $conversation->id);

        return redirect()->route('helpdesk.conversations.show', $conversation)
            ->with('status', 'Pertanyaan terkirim.');
    }

    public function show(HelpdeskConversation $helpdeskConversation)
    {
        abort_unless($helpdeskConversation->user_id === auth()->id()
            || auth()->user()?->can('helpdesk.manage'), 403);
        $helpdeskConversation->load('messages.sender', 'tickets.assignee', 'tickets.escalations.target');

        return view('helpdesk.conversations.show', compact('helpdeskConversation'));
    }
}
