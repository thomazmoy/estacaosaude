<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Models\FinancialAuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class FinancialAuditService
{
    /**
     * Registra um evento imutável na trilha de auditoria financeira (com hash de IP em conformidade LGPD).
     *
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     */
    public function record(
        string $event,
        string $description,
        ?Model $auditable = null,
        ?array $before = null,
        ?array $after = null,
        ?int $clinicUnitId = null,
        ?User $user = null
    ): FinancialAuditLog {
        $actor = $user ?? (auth()->user() instanceof User ? auth()->user() : null);

        $resolvedUnitId = $clinicUnitId;
        if ($resolvedUnitId === null && $auditable !== null) {
            $attrUnit = $auditable->getAttribute('clinic_unit_id') ?? $auditable->getAttribute('from_clinic_unit_id');
            if ($attrUnit !== null) {
                $resolvedUnitId = (int) $attrUnit;
            }
        }
        if ($resolvedUnitId === null && $actor !== null && $actor->clinic_unit_id !== null) {
            $resolvedUnitId = $actor->clinic_unit_id;
        }

        $ipHash = null;
        if (! app()->runningInConsole() && request()->ip()) {
            $ipHash = hash('sha256', (string) request()->ip());
        }

        return FinancialAuditLog::withoutGlobalScopes()->create([
            'clinic_unit_id' => $resolvedUnitId,
            'user_id' => $actor?->id,
            'event' => $event,
            'auditable_type' => $auditable ? $auditable->getMorphClass() : null,
            'auditable_id' => $auditable?->getKey() ? (int) $auditable->getKey() : null,
            'description' => mb_substr($description, 0, 255),
            'before_state' => $before,
            'after_state' => $after,
            'ip_hash' => $ipHash,
            'created_at' => now(),
        ]);
    }
}
