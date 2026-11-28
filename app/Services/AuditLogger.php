<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    public static function log(
        string $action,
        ?Model $subject = null,
        array $metadata = [],
        ?int $organizationId = null,
        ?int $userId = null
    ): AuditLog {
        return AuditLog::create([
            'organization_id' => $organizationId ?? ($subject?->organization_id ?? null),
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'metadata' => $metadata,
            'ip_address' => request()?->ip(),
        ]);
    }
}
