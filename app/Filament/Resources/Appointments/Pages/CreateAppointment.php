<?php

declare(strict_types=1);

namespace App\Filament\Resources\Appointments\Pages;

use App\Filament\Resources\Appointments\AppointmentResource;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Professional;
use App\Services\ScheduleService;
use Carbon\Carbon;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateAppointment extends CreateRecord
{
    protected static string $resource = AppointmentResource::class;

    public function mount(): void
    {
        parent::mount();

        $clientId = request()->query('client_id');
        if ($clientId) {
            $client = Client::find($clientId);
            if ($client) {
                $this->form->fill([
                    'client_id' => $client->id,
                    'patient_name' => $client->name,
                    'patient_phone' => $client->phone,
                    'patient_email' => $client->email ?? '',
                ]);
            }
        }
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['cancel_token_hash'] = filled($data['cancel_token_hash'] ?? null)
            ? $data['cancel_token_hash']
            : hash('sha256', Str::random(40));

        $data['consent_at'] = filled($data['consent_at'] ?? null)
            ? $data['consent_at']
            : now();

        $data['consent_text'] = filled($data['consent_text'] ?? null)
            ? $data['consent_text']
            : 'Agendamento cadastrado internamente pelo painel administrativo.';

        $data['ip_hash'] = filled($data['ip_hash'] ?? null)
            ? $data['ip_hash']
            : hash('sha256', request()->ip() ?? '127.0.0.1');

        $data['verification_code'] = filled($data['verification_code'] ?? null)
            ? $data['verification_code']
            : Appointment::generateVerificationCode(
                ! empty($data['clinic_unit_id']) ? (int) $data['clinic_unit_id'] : null,
                ! empty($data['starts_at']) ? Carbon::parse($data['starts_at']) : now()
            );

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
