<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuditLogger
{
    public function log(string $action, ?string $entityType = null, $entityId = null, array $metadata = [], string $status = 'success', ?Request $request = null): AuditLog
    {
        $request = $request ?: request();

        return AuditLog::create([
            'user_id' => auth()->id(),
            'actor_type' => auth()->check() ? 'user' : 'system',
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'status' => $status,
            'correlation_id' => (string) Str::uuid(),
            'metadata' => $metadata,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }
}
