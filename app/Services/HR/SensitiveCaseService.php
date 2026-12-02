<?php

namespace App\Services\HR;

use App\Models\SensitiveCase;
use App\Models\SensitiveCaseAssignment;
use App\Models\SensitiveCaseEvent;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SensitiveCaseService
{
    public function __construct(private AuditLogger $audit) {}

    public function create(User $reporter, array $data): SensitiveCase
    {
        $category = strtolower($data['category']);
        $highlySensitive = str_contains($category, 'pelecehan')
            || str_contains($category, 'diskriminasi')
            || str_contains($category, 'atasan');
        $needsAlternateRoute = str_contains($category, 'atasan')
            || str_contains($category, 'hr')
            || str_contains($category, 'manajer');

        return DB::transaction(function () use ($reporter, $data, $category, $highlySensitive, $needsAlternateRoute) {
            $case = SensitiveCase::create([
                'code' => 'SC-'.strtoupper(Str::random(8)),
                'reporter_id' => filter_var($data['anonymous'] ?? false, FILTER_VALIDATE_BOOLEAN) ? null : $reporter->id,
                'anonymous' => filter_var($data['anonymous'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'category' => $data['category'],
                'subject' => $data['subject'],
                'description' => $data['description'],
                'classification' => $highlySensitive ? 'highly_sensitive' : 'confidential',
                'status' => 'open',
            ]);

            $candidates = User::whereHas('roles', fn ($query) => $query->where('name', 'case_handler'))->get();
            $target = $needsAlternateRoute
                ? ($candidates->first() ?? User::whereHas('roles', fn ($q) => $q->where('name', 'superadmin'))->first())
                : ($candidates->first() ?? User::whereHas('roles', fn ($q) => $q->where('name', 'hr_admin'))->first());

            if ($target) {
                SensitiveCaseAssignment::create([
                    'sensitive_case_id' => $case->id,
                    'user_id' => $target->id,
                    'role' => 'handler',
                    'assigned_by' => $reporter->id,
                ]);
                $case->update(['status' => 'assigned']);
            }

            SensitiveCaseEvent::create([
                'sensitive_case_id' => $case->id,
                'actor_id' => $reporter->id,
                'event' => 'case_submitted',
                'metadata' => [
                    'category' => $category,
                    'classification' => $case->classification,
                    'alternate_route' => $needsAlternateRoute,
                ],
            ]);
            $this->audit->log('sensitive_case.submitted', SensitiveCase::class, $case->id, [
                'classification' => $case->classification,
            ]);

            return $case;
        });
    }

    public function logAccess(SensitiveCase $case, User $user, string $event, array $metadata = []): void
    {
        SensitiveCaseEvent::create([
            'sensitive_case_id' => $case->id,
            'actor_id' => $user->id,
            'event' => $event,
            'metadata' => $metadata,
        ]);
        $this->audit->log('sensitive_case.'.$event, SensitiveCase::class, $case->id, $metadata);
    }
}
