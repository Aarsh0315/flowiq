<?php

namespace App\Services\Admin;

use App\Models\AdminActivityLog;
use App\Models\User;

class AdminAudit
{
    /**
     * Store only known references and labels for changed fields.
     */
    public function record(User $actor, string $module, string $action, ?int $recordId = null, ?string $reference = null, array $fields = []): void
    {
        AdminActivityLog::create([
            'actor_id' => $actor->id,
            'actor_name' => $actor->name,
            'module' => $module,
            'action' => $action,
            'record_id' => $recordId,
            'record_reference' => $reference,
            'changed_fields' => array_values($fields),
        ]);
    }
}
