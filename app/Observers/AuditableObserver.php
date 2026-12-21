<?php

namespace App\Observers;

use App\Enums\AuditEvent;
use App\Services\Audit\AuditLogger;
use Illuminate\Database\Eloquent\Model;

final readonly class AuditableObserver
{
    public function __construct(
        private AuditLogger $auditLogger,
    ) {
    }

    public function created(Model $model): void
    {
        $this->auditLogger->log(
            auditable: $model,
            event: AuditEvent::Created,
            oldValues: null,
            newValues: $model->getAttributes(),
        );
    }

    public function updated(Model $model): void
    {
        $changes = $model->getChanges();
        unset($changes['updated_at']);

        if ($changes === []) {
            return;
        }

        $oldValues = [];
        foreach (array_keys($changes) as $key) {
            $oldValues[$key] = $model->getOriginal($key);
        }

        $this->auditLogger->log(
            auditable: $model,
            event: AuditEvent::Updated,
            oldValues: $oldValues,
            newValues: $changes,
        );
    }

    public function deleted(Model $model): void
    {
        $this->auditLogger->log(
            auditable: $model,
            event: AuditEvent::Deleted,
            oldValues: $model->getOriginal(),
            newValues: null,
        );
    }
}
