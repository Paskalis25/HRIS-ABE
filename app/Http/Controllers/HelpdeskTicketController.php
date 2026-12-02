<?php

namespace App\Http\Controllers;

use App\Models\HelpdeskTicket;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class HelpdeskTicketController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    private function authorizeManage(): void
    {
        abort_unless(auth()->user()?->can('helpdesk.manage'), 403);
    }

    public function index()
    {
        $this->authorizeManage();
        $tickets = HelpdeskTicket::with(['conversation.user', 'assignee'])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('helpdesk.tickets.index', compact('tickets'));
    }

    public function show(HelpdeskTicket $helpdeskTicket)
    {
        $this->authorizeManage();
        $helpdeskTicket->load('conversation.messages', 'assignee', 'escalations');

        return view('helpdesk.tickets.show', compact('helpdeskTicket'));
    }

    public function assign(Request $request, HelpdeskTicket $helpdeskTicket)
    {
        $this->authorizeManage();
        $data = $request->validate([
            'assigned_to' => ['required', 'exists:users,id'],
        ]);
        $helpdeskTicket->update([
            'assigned_to' => $data['assigned_to'],
            'status' => 'in_progress',
        ]);
        $this->audit->log('helpdesk_ticket.assigned', HelpdeskTicket::class, $helpdeskTicket->id, $data);

        return back()->with('status', 'Tiket ditugaskan.');
    }

    public function resolve(HelpdeskTicket $helpdeskTicket)
    {
        $this->authorizeManage();
        $helpdeskTicket->update(['status' => 'resolved']);
        $this->audit->log('helpdesk_ticket.resolved', HelpdeskTicket::class, $helpdeskTicket->id);

        return back()->with('status', 'Tiket diselesaikan.');
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function edit(HelpdeskTicket $helpdeskTicket)
    {
        abort(404);
    }

    public function update(Request $request, HelpdeskTicket $helpdeskTicket)
    {
        abort(404);
    }

    public function destroy(HelpdeskTicket $helpdeskTicket)
    {
        abort(404);
    }
}
