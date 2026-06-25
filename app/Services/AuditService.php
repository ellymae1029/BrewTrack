<?php

namespace App\Services;

use App\Models\AuditLog;

class AuditService
{
    public static function log(string $action, string $targetTable, ?int $targetId = null, ?string $details = null): void
    {
        $audit = new AuditLog();
        $audit->create([
            'user_id' => $_SESSION['user_id'] ?? null,
            'action' => $action,
            'target_table' => $targetTable,
            'target_id' => $targetId,
            'details' => $details,
        ]);
    }
}
