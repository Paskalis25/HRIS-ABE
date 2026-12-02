<?php

return [
    'retention_days' => [
        'candidates' => (int) env('RETENTION_CANDIDATES_DAYS', 365),
        'helpdesk_conversations' => (int) env('RETENTION_HELPDESK_DAYS', 180),
        'agent_runs' => (int) env('RETENTION_AGENT_RUNS_DAYS', 90),
        'audit_logs' => (int) env('RETENTION_AUDIT_DAYS', 365),
        'sensitive_cases' => (int) env('RETENTION_SENSITIVE_CASES_DAYS', 730),
    ],
];
