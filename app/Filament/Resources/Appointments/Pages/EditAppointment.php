<?php

declare(strict_types=1);

namespace App\Filament\Resources\Appointments\Pages;

use App\Filament\Resources\Appointments\AppointmentResource;
use App\Models\Appointment;
use App\Models\Professional;
use App\Services\ScheduleService;
use Carbon\Carbon;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAppointment extends EditRecord
{
    protected static string $resource = AppointmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (empty($data['verification_code']) && ! empty($this->record)) {
            $data['verification_code'] = $this->record->verification_code ?: Appointment::generateVerificationCode(
                $this->record->clinic_unit_id,
                $this->record->starts_at ?? now()
            );
            if (empty($this->record->verification_code)) {
                $this->record->updateQuietly(['verification_code' => $data['verification_code']]);
            }
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (filled($data['appointment_date'] ?? null) && filled($data['appointment_time'] ?? null)) {
            $dateStr = is_string($data['appointment_date']) ? substr($data['appointment_date'], 0, 10) : Carbon::parse($data['appointment_date'])->format('Y-m-d');
            $timeStr = substr((string) $data['appointment_time'], 0, 5);
            $data['starts_at'] = Carbon::parse("{$dateStr} {$timeStr}");

            $prof = ! empty($data['professional_id']) ? Professional::find($data['professional_id']) : null;
            $duration = (int) ($prof?->slot_minutes ?? 30);
            if ($prof && $prof->attendance_type?->value === 'continuous' && $prof->continuous_slots && $prof->start_time && $prof->end_time) {
                $startP = Carbon::parse($prof->start_time);
                $endP = Carbon::parse($prof->end_time);
                $total = abs((int) $startP->diffInMinutes($endP));
                $duration = max(5, (int) floor($total / $prof->continuous_slots) - (int) ($prof->buffer_minutes ?? 0));
            }
            $data['ends_at'] = Carbon::parse($data['starts_at'])->copy()->addMinutes($duration);

            if ($prof) {
                $matching = app(ScheduleService::class)->findMatchingProfessionalForSlot(
                    $prof->team_member_id,
                    $dateStr,
                    $timeStr,
                    $data['bookable_type'] ?? null,
                    ! empty($data['bookable_id']) ? (int) $data['bookable_id'] : null,
                    onlineOnly: false,
                    fallbackProfessionalId: $prof->id,
                );
                if ($matching) {
                    $data['professional_id'] = $matching->id;
                }
            }
        } elseif (filled($data['starts_at'] ?? null) && blank($data['ends_at'] ?? null)) {
            $prof = Professional::find($data['professional_id'] ?? null);
            $duration = (int) ($prof?->slot_minutes ?? 30);
            $data['ends_at'] = Carbon::parse($data['starts_at'])->copy()->addMinutes($duration);
        }

        unset($data['appointment_date'], $data['appointment_time']);

        return $data;
    }
}
