<?php

namespace App\Services\Audit;

use App\Enums\AuditEvent;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

final class AuditLogger
{
    /**
     * @var list<string>
     */
    private const IGNORED_ATTRIBUTES = [
        'password',
        'remember_token',
        'created_at',
        'updated_at',
    ];

    /**
     * @param array<string, mixed>|null $oldValues
     * @param array<string, mixed>|null $newValues
     */
    public function log(
        Model $auditable,
        AuditEvent $event,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?Model $actor = null,
    ): void {
        try {
            $resolvedActor = $actor ?? $this->resolveActor();

            AuditLog::query()->create([
                'actor_type' => $resolvedActor?->getMorphClass(),
                'actor_id' => $resolvedActor?->getKey(),
                'auditable_type' => $auditable->getMorphClass(),
                'auditable_id' => $auditable->getKey(),
                'event' => $event->value,
                'old_values' => $oldValues !== null ? $this->filterAttributes($oldValues) : null,
                'new_values' => $newValues !== null ? $this->filterAttributes($newValues) : null,
                'ip_address' => request()->ip(),
            ]);

        } catch (Throwable $exception) {
            Log::error('Ошибка при записи в журнал аудита', [
                'event' => $event->value,
                'auditable_type' => $auditable->getMorphClass(),
                'auditable_id' => $auditable->getKey(),
                'error' => $exception->getMessage(),
            ]);
        }
    }

    public function logLogin(User $user, string $contact): void
    {
        $this->log(
            auditable: $user,
            event: AuditEvent::Login,
            oldValues: null,
            newValues: ['contact' => $contact],
            actor: $user,
        );
    }

    private function resolveActor(): ?Model
    {
        $actor = Auth::guard('admin')->user()
            ?? Auth::guard('sanctum')->user()
            ?? Auth::user();

        return $actor instanceof Model ? $actor : null;
    }

    /**
     * @param array<string, mixed> $attributes
     *
     * @return array<string, mixed>
     */
    private function filterAttributes(array $attributes): array
    {
        return array_diff_key($attributes, array_flip(self::IGNORED_ATTRIBUTES));
    }
}
