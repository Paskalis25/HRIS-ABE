<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index()
    {
        $logs = AuditLog::with('user')->orderByDesc('created_at')->paginate(25);

        return view('audit.index', compact('logs'));
    }

    public function show(AuditLog $auditLog)
    {
        $auditLog->load('user');

        return view('audit.show', compact('auditLog'));
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function edit(AuditLog $auditLog)
    {
        abort(404);
    }

    public function update(Request $request, AuditLog $auditLog)
    {
        abort(404);
    }

    public function destroy(AuditLog $auditLog)
    {
        abort(404);
    }
}
