<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AppointmentStatus;
use App\Enums\PublishStatus;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Exam;
use App\Models\Page;
use App\Models\Professional;
use App\Models\SiteSetting;
use App\Services\ScheduleService;
use App\Services\TurnstileService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::current();
        $page = Page::where('slug', 'agendamento-online')->first();

        $consultations = Consultation::where('status', PublishStatus::Published)
            ->orderBy('title')
            ->get();

        $exams = Exam::where('status', PublishStatus::Published)
            ->orderBy('title')
            ->get();

        $professionals = Professional::with('teamMember')
            ->where('is_active', true)
            ->where('accepts_online', true)
            ->get();

        return view('site.appointment', compact(
            'settings',
            'page',
            'consultations',
            'exams',
            'professionals'
        ));
    }

    public function availableSlots(Request $request, ScheduleService $scheduleService): JsonResponse
    {
        $request->validate([
            'professional_id' => ['required', 'integer', 'exists:professionals,id'],
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $slots = $scheduleService->getAvailableSlots(
            (int) $request->input('professional_id'),
            (string) $request->input('date')
        );

        return response()->json([
            'slots' => $slots,
        ]);
    }

    public function store(Request $request, ScheduleService $scheduleService, TurnstileService $turnstile): RedirectResponse
    {
        $request->validate([
            'professional_id' => ['required', 'integer', 'exists:professionals,id'],
            'bookable_type' => ['required', 'string', 'in:consultation,exam'],
            'bookable_id' => ['required', 'integer'],
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
            'patient_name' => ['required', 'string', 'max:255'],
            'patient_phone' => ['required', 'string', 'max:50'],
            'patient_email' => ['required', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'consent' => ['required', 'accepted'],
            'cf-turnstile-response' => ['nullable', 'string'],
        ], [
            'consent.accepted' => 'É obrigatório aceitar os termos de consentimento e privacidade para realizar o agendamento.',
        ]);

        if (! $turnstile->verify($request->input('cf-turnstile-response'), $request->ip())) {
            return back()->withInput()->withErrors([
                'turnstile' => 'Validação anti-spam falhou. Por favor, tente novamente.',
            ]);
        }

        $professionalId = (int) $request->input('professional_id');
        $dateString = (string) $request->input('date');
        $timeString = (string) $request->input('time');

        $professional = Professional::findOrFail($professionalId);
        $startsAt = Carbon::parse($dateString.' '.$timeString);
        $endsAt = $startsAt->copy()->addMinutes($professional->slot_minutes);

        $cancelTokenPlain = Str::random(40);
        $cancelTokenHash = hash('sha256', $cancelTokenPlain);

        try {
            DB::transaction(function () use ($request, $professionalId, $startsAt, $endsAt, $cancelTokenHash): void {
                // Bloqueio pessimista contra concorrência e agendamento duplo
                $conflict = Appointment::query()
                    ->where('professional_id', $professionalId)
                    ->where('status', '!=', AppointmentStatus::Cancelled->value)
                    ->where(function ($query) use ($startsAt, $endsAt): void {
                        $query->where(function ($q) use ($startsAt, $endsAt): void {
                            $q->where('starts_at', '<', $endsAt)
                                ->where('ends_at', '>', $startsAt);
                        });
                    })
                    ->lockForUpdate()
                    ->exists();

                if ($conflict) {
                    throw new \RuntimeException('O horário selecionado acabou de ser reservado por outro paciente. Por favor, escolha outro horário.');
                }

                Appointment::create([
                    'professional_id' => $professionalId,
                    'bookable_type' => $request->input('bookable_type'),
                    'bookable_id' => (int) $request->input('bookable_id'),
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                    'status' => AppointmentStatus::Pending,
                    'patient_name' => $request->input('patient_name'),
                    'patient_phone' => $request->input('patient_phone'),
                    'patient_email' => $request->input('patient_email'),
                    'notes' => $request->input('notes'),
                    'cancel_token_hash' => $cancelTokenHash,
                    'consent_at' => now(),
                    'consent_text' => 'Consentimento fornecido para agendamento e contato sobre a consulta/exame.',
                    'ip_hash' => hash('sha256', (string) $request->ip()),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors([
                'schedule' => $e->getMessage(),
            ]);
        }

        return redirect()->route('agendamento.confirmado', [
            'token' => $cancelTokenPlain,
            'data' => $startsAt->format('d/m/Y'),
            'hora' => $startsAt->format('H:i'),
        ]);
    }

    public function confirmed(Request $request): View
    {
        $settings = SiteSetting::current();
        $date = $request->query('data');
        $time = $request->query('hora');
        $token = $request->query('token');

        return view('site.appointment-confirmed', compact('settings', 'date', 'time', 'token'));
    }

    public function cancel(string $token): View
    {
        $settings = SiteSetting::current();
        $tokenHash = hash('sha256', $token);

        $appointment = Appointment::where('cancel_token_hash', $tokenHash)->first();

        if (! $appointment) {
            abort(404, 'Agendamento não encontrado ou link de cancelamento inválido.');
        }

        if ($appointment->status === AppointmentStatus::Cancelled) {
            return view('site.appointment-cancelled', [
                'settings' => $settings,
                'alreadyCancelled' => true,
                'appointment' => $appointment,
            ]);
        }

        $appointment->update([
            'status' => AppointmentStatus::Cancelled,
        ]);

        return view('site.appointment-cancelled', [
            'settings' => $settings,
            'alreadyCancelled' => false,
            'appointment' => $appointment,
        ]);
    }
}
