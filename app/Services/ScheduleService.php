<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Enums\ScheduleExceptionType;
use App\Models\Appointment;
use App\Models\Professional;
use App\Models\ScheduleException;
use App\Models\ScheduleRule;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ScheduleService
{
    /**
     * Retorna a lista de horários disponíveis em formato ['08:00', '08:30', ...]
     *
     * @return array<string>
     */
    public function getAvailableSlots(int $professionalId, string $dateString): array
    {
        $professional = Professional::where('id', $professionalId)
            ->where('is_active', true)
            ->where('accepts_online', true)
            ->first();

        if (! $professional) {
            return [];
        }

        $date = Carbon::parse($dateString)->startOfDay();
        $now = Carbon::now();

        // Limite máximo de antecedência em dias
        if ($date->diffInDays($now->copy()->startOfDay(), false) < -($professional->max_days_ahead)) {
            return [];
        }

        // Não permite datas passadas
        if ($date->lt($now->copy()->startOfDay())) {
            return [];
        }

        $weekday = $date->dayOfWeek; // 0 (Domingo) a 6 (Sábado)

        /** @var Collection<int, ScheduleRule> $rules */
        $rules = $professional->scheduleRules()
            ->where('weekday', $weekday)
            ->where('is_active', true)
            ->get();

        if ($rules->isEmpty()) {
            return [];
        }

        $slotMinutes = max(10, $professional->slot_minutes);
        $minNoticeHours = $professional->min_notice_hours;
        $minTimeAllowed = $now->copy()->addHours($minNoticeHours);

        // Busca bloqueios/exceções na data para o profissional ou globais
        $dayStart = $date->copy()->startOfDay();
        $dayEnd = $date->copy()->endOfDay();

        $exceptions = ScheduleException::query()
            ->where(function ($query) use ($professionalId): void {
                $query->whereNull('professional_id')
                    ->orWhere('professional_id', $professionalId);
            })
            ->where('starts_at', '<=', $dayEnd)
            ->where('ends_at', '>=', $dayStart)
            ->where('type', ScheduleExceptionType::Block->value)
            ->get();

        // Busca agendamentos ativos já existentes para o profissional no dia
        $existingAppointments = Appointment::query()
            ->where('professional_id', $professionalId)
            ->where('starts_at', '>=', $dayStart)
            ->where('starts_at', '<=', $dayEnd)
            ->where('status', '!=', AppointmentStatus::Cancelled->value)
            ->get();

        $availableSlots = [];

        foreach ($rules as $rule) {
            $slotStart = Carbon::parse($dateString.' '.$rule->start_time);
            $ruleEnd = Carbon::parse($dateString.' '.$rule->end_time);

            while ($slotStart->copy()->addMinutes($slotMinutes)->lte($ruleEnd)) {
                $slotEnd = $slotStart->copy()->addMinutes($slotMinutes);

                // Verifica tempo mínimo de antecedência se o agendamento for hoje
                if ($slotStart->lte($minTimeAllowed)) {
                    $slotStart->addMinutes($slotMinutes);

                    continue;
                }

                // Verifica se colide com alguma exceção/bloqueio
                $hasBlock = $exceptions->contains(function (ScheduleException $exc) use ($slotStart, $slotEnd): bool {
                    return $slotStart->lt($exc->ends_at) && $slotEnd->gt($exc->starts_at);
                });

                if ($hasBlock) {
                    $slotStart->addMinutes($slotMinutes);

                    continue;
                }

                // Verifica se colide com agendamento existente
                $hasAppointment = $existingAppointments->contains(function (Appointment $app) use ($slotStart, $slotEnd): bool {
                    return $slotStart->lt($app->ends_at) && $slotEnd->gt($app->starts_at);
                });

                if (! $hasAppointment) {
                    $availableSlots[] = $slotStart->format('H:i');
                }

                $slotStart->addMinutes($slotMinutes);
            }
        }

        return array_values(array_unique($availableSlots));
    }
}
