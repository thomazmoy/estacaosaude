<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceCategory;
use App\Enums\AttendanceType;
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
     * reunindo todos os registros de disponibilidade ativos do mesmo médico/profissional.
     *
     * @return array<string>
     */
    public function getAvailableSlots(
        int $professionalId,
        string $dateString,
        ?string $category = null,
        ?int $bookableId = null,
        bool $onlineOnly = true,
        ?string $modality = null,
        ?int $convenioId = null,
        ?int $unitId = null,
        ?string $attendanceModality = null,
    ): array {
        $baseProfessional = Professional::with('teamMember')
            ->where('id', $professionalId)
            ->where('is_active', true)
            ->when($onlineOnly, fn ($q) => $q->where('accepts_online', true))
            ->first();

        if (! $baseProfessional) {
            return [];
        }

        $date = Carbon::parse($dateString)->startOfDay();
        $now = Carbon::now();

        // Não permite datas passadas
        if ($date->lt($now->copy()->startOfDay())) {
            return [];
        }

        // Obtém todos os cadastros ativos e online deste mesmo médico (ou do atendimento geral) compatíveis com a modalidade e unidade
        $doctorRecords = Professional::query()
            ->when(
                $baseProfessional->team_member_id,
                fn ($q) => $q->where('team_member_id', $baseProfessional->team_member_id),
                fn ($q) => $q->where('id', $baseProfessional->id)
            )
            ->where('is_active', true)
            ->when($onlineOnly, fn ($q) => $q->where('accepts_online', true))
            ->when($attendanceModality, fn ($q) => $q->forModality($attendanceModality))
            ->when($attendanceModality !== 'online' && $unitId, fn ($q) => $q->forClinicUnit($unitId))
            ->when($modality === 'particular', function ($q): void {
                $q->where(function ($sub): void {
                    $sub->whereNull('attendance_mode')
                        ->orWhereIn('attendance_mode', ['both', 'particular']);
                });
            })
            ->when($modality === 'convenio', function ($q) use ($convenioId): void {
                $q->where(function ($sub) use ($convenioId): void {
                    $sub->whereIn('attendance_mode', ['both', 'convenio']);
                    if ($convenioId) {
                        $sub->whereHas('convenios', fn ($cq) => $cq->where('convenios.id', $convenioId));
                    }
                });
            })
            ->when($category && $bookableId, function ($query) use ($category, $bookableId): void {
                $query->where(function ($q) use ($category, $bookableId): void {
                    $q->where(function ($sub) use ($category, $bookableId): void {
                        $sub->where('category', $category)
                            ->where('bookable_id', $bookableId);
                    })->orWhereHas('bookables', function ($sub) use ($category, $bookableId): void {
                        $sub->where('bookable_type', $category)
                            ->where('bookable_id', $bookableId);
                    });
                });
            }, function ($query) use ($baseProfessional): void {
                if ($baseProfessional->category && $baseProfessional->bookable_id) {
                    $categoryVal = $baseProfessional->category instanceof AttendanceCategory
                        ? $baseProfessional->category->value
                        : (string) $baseProfessional->category;

                    $query->where(function ($q) use ($categoryVal, $baseProfessional): void {
                        $q->where(function ($sub) use ($categoryVal, $baseProfessional): void {
                            $sub->where('category', $categoryVal)
                                ->where('bookable_id', $baseProfessional->bookable_id);
                        })->orWhereHas('bookables', function ($sub) use ($categoryVal, $baseProfessional): void {
                            $sub->where('bookable_type', $categoryVal)
                                ->where('bookable_id', $baseProfessional->bookable_id);
                        });
                    });
                }
            })
            ->get();

        if ($doctorRecords->isEmpty()) {
            return [];
        }

        // Todos os cadastros do médico no sistema para bloqueio pessimista unificado contra colisões
        $allDoctorProfessionalIds = $baseProfessional->team_member_id
            ? Professional::query()
                ->where('team_member_id', $baseProfessional->team_member_id)
                ->pluck('id')
                ->all()
            : [$baseProfessional->id];

        // Busca bloqueios/exceções na data para qualquer disponibilidade do médico ou globais
        $dayStart = $date->copy()->startOfDay();
        $dayEnd = $date->copy()->endOfDay();

        $exceptions = ScheduleException::query()
            ->where(function ($query) use ($allDoctorProfessionalIds): void {
                $query->whereNull('professional_id')
                    ->orWhereIn('professional_id', $allDoctorProfessionalIds);
            })
            ->where('starts_at', '<=', $dayEnd)
            ->where('ends_at', '>=', $dayStart)
            ->where('type', ScheduleExceptionType::Block->value)
            ->get();

        // Busca exceções do tipo Horário Extra vigentes na data (para sábados, domingos ou plantões)
        $extraExceptions = ScheduleException::query()
            ->where(function ($query) use ($allDoctorProfessionalIds): void {
                $query->whereNull('professional_id')
                    ->orWhereIn('professional_id', $allDoctorProfessionalIds);
            })
            ->where('starts_at', '<=', $dayEnd)
            ->where('ends_at', '>=', $dayStart)
            ->where('type', ScheduleExceptionType::Extra->value)
            ->get();

        // Busca agendamentos ativos já existentes para o médico no dia em qualquer uma de suas disponibilidades
        $existingAppointments = Appointment::query()
            ->whereIn('professional_id', $allDoctorProfessionalIds)
            ->where('starts_at', '>=', $dayStart)
            ->where('starts_at', '<=', $dayEnd)
            ->where('status', '!=', AppointmentStatus::Cancelled->value)
            ->get();

        $weekday = $date->dayOfWeek; // 0 (Domingo) a 6 (Sábado)
        $availableSlots = [];

        foreach ($doctorRecords as $professional) {
            // Filtra os horários extras específicos para este profissional ou globais na data
            $profExtras = $extraExceptions->filter(function (ScheduleException $exc) use ($professional): bool {
                return is_null($exc->professional_id) || $exc->professional_id === $professional->id;
            });

            // Verifica se a data atual está dentro do intervalo regular deste cadastro
            $isWithinRegularDates = true;

            if ($professional->start_date && $date->lt($professional->start_date->copy()->startOfDay())) {
                $isWithinRegularDates = false;
            }

            if ($professional->end_date && $date->gt($professional->end_date->copy()->startOfDay())) {
                $isWithinRegularDates = false;
            }

            if ($professional->max_days_ahead && ! $professional->end_date) {
                if ($date->diffInDays($now->copy()->startOfDay(), false) < -($professional->max_days_ahead)) {
                    $isWithinRegularDates = false;
                }
            }

            // Se a data estiver fora do período regular E não houver horário extra nesta data, pula este cadastro
            if (! $isWithinRegularDates && $profExtras->isEmpty()) {
                continue;
            }

            /** @var Collection<int, ScheduleRule> $rules */
            $rules = $professional->scheduleRules()
                ->where('weekday', $weekday)
                ->where('is_active', true)
                ->get();

            // Define as janelas de horário disponíveis para o dia
            $timeWindows = [];

            // Atendimento semanal regular só se aplica dentro das datas do período regular
            if ($isWithinRegularDates) {
                if ($rules->isNotEmpty()) {
                    foreach ($rules as $rule) {
                        $timeWindows[] = [
                            'start_time' => (string) $rule->start_time,
                            'end_time' => (string) $rule->end_time,
                            'attendance_type' => $professional->attendance_type,
                            'slot_minutes' => $professional->slot_minutes,
                            'continuous_slots' => $professional->continuous_slots,
                            'buffer_minutes' => $professional->buffer_minutes,
                            'min_notice_hours' => $professional->min_notice_hours,
                        ];
                    }
                } elseif ($professional->start_time && $professional->end_time && $date->isWeekday()) {
                    // Atendimento padrão do cadastro: SOMENTE de segunda a sexta-feira
                    $timeWindows[] = [
                        'start_time' => (string) $professional->start_time,
                        'end_time' => (string) $professional->end_time,
                        'attendance_type' => $professional->attendance_type,
                        'slot_minutes' => $professional->slot_minutes,
                        'continuous_slots' => $professional->continuous_slots,
                        'buffer_minutes' => $professional->buffer_minutes,
                        'min_notice_hours' => $professional->min_notice_hours,
                    ];
                }
            }

            // Adiciona horários extras da seção Exceções & Bloqueios (permitindo atendimento aos sábados, domingos ou plantões)
            $profExtras = $extraExceptions->filter(function (ScheduleException $exc) use ($professional): bool {
                return is_null($exc->professional_id) || $exc->professional_id === $professional->id;
            });

            foreach ($profExtras as $extra) {
                $extraStart = $extra->starts_at->lt($dayStart) ? $dayStart : $extra->starts_at;
                $extraEnd = $extra->ends_at->gt($dayEnd) ? $dayEnd : $extra->ends_at;

                if ($extraEnd->gt($extraStart)) {
                    $timeWindows[] = [
                        'start_time' => $extraStart->format('H:i'),
                        'end_time' => $extraEnd->format('H:i'),
                        'attendance_type' => $extra->attendance_type ?? $professional->attendance_type,
                        'slot_minutes' => $extra->slot_minutes ?? $professional->slot_minutes,
                        'continuous_slots' => $extra->continuous_slots ?? $professional->continuous_slots,
                        'buffer_minutes' => $extra->buffer_minutes ?? $professional->buffer_minutes,
                        'min_notice_hours' => $extra->min_notice_hours ?? $professional->min_notice_hours,
                    ];
                }
            }

            if (empty($timeWindows)) {
                continue;
            }

            foreach ($timeWindows as $window) {
                $windowStart = Carbon::parse($dateString.' '.$window['start_time']);
                $windowEnd = Carbon::parse($dateString.' '.$window['end_time']);

                if ($windowEnd->lte($windowStart)) {
                    continue;
                }

                $rawType = $window['attendance_type'] ?? 'duration';
                $attendanceTypeValue = $rawType instanceof AttendanceType ? $rawType->value : (string) ($rawType?->value ?? $rawType);
                $isContinuous = $attendanceTypeValue === 'continuous';

                $minNoticeHours = (int) ($window['min_notice_hours'] ?? 0);
                $minTimeAllowed = $now->copy()->addHours($minNoticeHours);
                $bufferMinutes = (int) ($window['buffer_minutes'] ?? 0);
                $continuousSlots = (int) ($window['continuous_slots'] ?? 0);
                $slotMinutes = max(5, (int) ($window['slot_minutes'] ?? 30));

                if ($isContinuous && $continuousSlots > 0) {
                    // Modo contínuo: divide o intervalo pela quantidade de agendamentos cadastrada
                    $totalMinutes = abs((int) $windowStart->diffInMinutes($windowEnd));
                    $stepMinutes = max(5, (int) floor($totalMinutes / $continuousSlots));
                    $slotDuration = max(5, $stepMinutes - $bufferMinutes);

                    $currentStart = $windowStart->copy();
                    for ($i = 0; $i < $continuousSlots; $i++) {
                        if ($currentStart->gte($windowEnd)) {
                            break;
                        }

                        $currentEnd = $currentStart->copy()->addMinutes($slotDuration);
                        $slotIntervalEnd = $currentStart->copy()->addMinutes($stepMinutes);

                        // Verifica antecedência mínima se for hoje
                        if ($currentStart->lte($minTimeAllowed)) {
                            $currentStart->addMinutes($stepMinutes);

                            continue;
                        }

                        // Verifica se colide com exceção/bloqueio
                        $hasBlock = $exceptions->contains(function (ScheduleException $exc) use ($currentStart, $slotIntervalEnd): bool {
                            return $currentStart->lt($exc->ends_at) && $slotIntervalEnd->gt($exc->starts_at);
                        });

                        if ($hasBlock) {
                            $currentStart->addMinutes($stepMinutes);

                            continue;
                        }

                        // Verifica se colide com agendamento existente do médico
                        $hasAppointment = $existingAppointments->contains(function (Appointment $app) use ($currentStart, $slotIntervalEnd): bool {
                            return $currentStart->lt($app->ends_at) && $slotIntervalEnd->gt($app->starts_at);
                        });

                        if (! $hasAppointment) {
                            $availableSlots[] = $currentStart->format('H:i');
                        }

                        $currentStart->addMinutes($stepMinutes);
                    }
                } else {
                    // Modo por duração
                    $stepMinutes = $slotMinutes + $bufferMinutes;

                    $currentStart = $windowStart->copy();
                    while ($currentStart->copy()->addMinutes($slotMinutes)->lte($windowEnd)) {
                        $currentEnd = $currentStart->copy()->addMinutes($slotMinutes);

                        if ($currentStart->lte($minTimeAllowed)) {
                            $currentStart->addMinutes($stepMinutes);

                            continue;
                        }

                        $hasBlock = $exceptions->contains(function (ScheduleException $exc) use ($currentStart, $currentEnd): bool {
                            return $currentStart->lt($exc->ends_at) && $currentEnd->gt($exc->starts_at);
                        });

                        if ($hasBlock) {
                            $currentStart->addMinutes($stepMinutes);

                            continue;
                        }

                        $hasAppointment = $existingAppointments->contains(function (Appointment $app) use ($currentStart, $currentEnd): bool {
                            return $currentStart->lt($app->ends_at) && $currentEnd->gt($app->starts_at);
                        });

                        if (! $hasAppointment) {
                            $availableSlots[] = $currentStart->format('H:i');
                        }

                        $currentStart->addMinutes($stepMinutes);
                    }
                }
            }
        }

        $unique = array_values(array_unique($availableSlots));
        sort($unique);

        return $unique;
    }

    /**
     * Localiza qual registro de disponibilidade do médico é responsável por fornecer
     * um determinado horário em uma data para o atendimento especificado.
     */
    public function findMatchingProfessionalForSlot(
        ?int $teamMemberId,
        string $dateString,
        string $timeString,
        ?string $category = null,
        ?int $bookableId = null,
        bool $onlineOnly = true,
        ?string $modality = null,
        ?int $convenioId = null,
        ?int $unitId = null,
        ?int $fallbackProfessionalId = null,
        ?string $attendanceModality = null,
    ): ?Professional {
        $date = Carbon::parse($dateString)->startOfDay();
        $targetTime = Carbon::parse($dateString.' '.$timeString);

        $candidates = Professional::query()
            ->when(
                $teamMemberId,
                fn ($q) => $q->where('team_member_id', $teamMemberId),
                fn ($q) => $fallbackProfessionalId ? $q->where('id', $fallbackProfessionalId) : $q->whereNull('team_member_id')
            )
            ->where('is_active', true)
            ->when($onlineOnly, fn ($q) => $q->where('accepts_online', true))
            ->when($attendanceModality, fn ($q) => $q->forModality($attendanceModality))
            ->when($attendanceModality !== 'online' && $unitId, fn ($q) => $q->forClinicUnit($unitId))
            ->when($modality === 'particular', function ($q): void {
                $q->where(function ($sub): void {
                    $sub->whereNull('attendance_mode')
                        ->orWhereIn('attendance_mode', ['both', 'particular']);
                });
            })
            ->when($modality === 'convenio', function ($q) use ($convenioId): void {
                $q->where(function ($sub) use ($convenioId): void {
                    $sub->whereIn('attendance_mode', ['both', 'convenio']);
                    if ($convenioId) {
                        $sub->whereHas('convenios', fn ($cq) => $cq->where('convenios.id', $convenioId));
                    }
                });
            })
            ->when($category && $bookableId, function ($query) use ($category, $bookableId): void {
                $query->where(function ($q) use ($category, $bookableId): void {
                    $q->where(function ($sub) use ($category, $bookableId): void {
                        $sub->where('category', $category)
                            ->where('bookable_id', $bookableId);
                    })->orWhereHas('bookables', function ($sub) use ($category, $bookableId): void {
                        $sub->where('bookable_type', $category)
                            ->where('bookable_id', $bookableId);
                    });
                });
            })
            ->get();

        foreach ($candidates as $prof) {
            if ($prof->start_date && $date->lt($prof->start_date->copy()->startOfDay())) {
                continue;
            }
            if ($prof->end_date && $date->gt($prof->end_date->copy()->startOfDay())) {
                continue;
            }

            $weekday = $date->dayOfWeek;
            $rules = $prof->scheduleRules()->where('weekday', $weekday)->where('is_active', true)->get();

            $windows = [];
            if ($rules->isNotEmpty()) {
                foreach ($rules as $rule) {
                    $windows[] = [(string) $rule->start_time, (string) $rule->end_time];
                }
            } elseif ($prof->start_time && $prof->end_time && $date->isWeekday()) {
                $windows[] = [(string) $prof->start_time, (string) $prof->end_time];
            }

            // Considera também horários extras de sábados, domingos ou plantões
            $dayStart = $date->copy()->startOfDay();
            $dayEnd = $date->copy()->endOfDay();
            $extras = ScheduleException::query()
                ->where(function ($q) use ($prof): void {
                    $q->whereNull('professional_id')
                        ->orWhere('professional_id', $prof->id);
                })
                ->where('starts_at', '<=', $dayEnd)
                ->where('ends_at', '>=', $dayStart)
                ->where('type', ScheduleExceptionType::Extra->value)
                ->get();

            foreach ($extras as $extra) {
                $extraStart = $extra->starts_at->lt($dayStart) ? $dayStart : $extra->starts_at;
                $extraEnd = $extra->ends_at->gt($dayEnd) ? $dayEnd : $extra->ends_at;

                if ($extraEnd->gt($extraStart)) {
                    $windows[] = [$extraStart->format('H:i'), $extraEnd->format('H:i')];
                }
            }

            foreach ($windows as $window) {
                $wStart = Carbon::parse($dateString.' '.$window[0]);
                $wEnd = Carbon::parse($dateString.' '.$window[1]);

                if ($targetTime->gte($wStart) && $targetTime->lt($wEnd)) {
                    return $prof;
                }
            }
        }

        return $candidates->first();
    }
}
