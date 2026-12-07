<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceModality;
use App\Enums\PublishStatus;
use App\Enums\ScheduleExceptionType;
use App\Models\Appointment;
use App\Models\ClinicUnit;
use App\Models\Combo;
use App\Models\Consultation;
use App\Models\Convenio;
use App\Models\Dentistry;
use App\Models\Exam;
use App\Models\Page;
use App\Models\Professional;
use App\Models\ScheduleException;
use App\Models\SiteSetting;
use App\Models\Therapy;
use App\Services\Finance\DepositService;
use App\Services\ScheduleService;
use App\Services\TurnstileService;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $settings = SiteSetting::current();

        if (! ($settings->online_booking_enabled ?? true)) {
            abort(404);
        }

        Professional::deactivateExpiredOnlineBookings();

        $page = Page::where('slug', 'agendamento-online')->first();

        $units = ClinicUnit::activeForSite($settings);
        $hasUnits = $units->isNotEmpty();

        $unitsData = $units->map(fn (ClinicUnit $u): array => [
            'id' => $u->id,
            'name' => $u->name,
            'slug' => $u->slug,
            'address_full' => $u->address_full,
            'phone' => $u->phone,
            'whatsapp' => $u->whatsapp,
            'opening_hours' => $u->opening_hours,
            'image_url' => $u->image_path ? asset('storage/'.$u->image_path) : null,
        ])->values();

        $initialUnit = null;
        if ($hasUnits) {
            $requestedUnit = $request->query('unidade');
            if ($requestedUnit) {
                $initialUnit = $units->first(fn (ClinicUnit $u): bool => (string) $u->id === (string) $requestedUnit || $u->slug === (string) $requestedUnit);
            }
            if (! $initialUnit && $units->count() === 1) {
                $initialUnit = $units->first();
            }
        }

        $hasConvenios = ($settings->convenios_enabled ?? true) && Convenio::query()
            ->where('is_active', true)
            ->whereHas('professionals', function ($q): void {
                $q->availableForOnlineBooking()
                    ->whereIn('attendance_mode', ['convenio', 'both']);
            })
            ->exists();

        $telemedicineEnabled = (bool) ($settings->telemedicine_enabled ?? true);

        $categoriesConfig = [
            'consultation' => [
                'id' => 'consultation',
                'name' => 'Consulta',
                'label' => 'Consulta Médica',
                'description' => 'Atendimento médico presencial ou online',
                'svg_path' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
                'enabled' => (bool) ($settings->consultations_enabled ?? true),
                'has_records' => Consultation::where('status', PublishStatus::Published)->exists(),
                'supports_online' => $telemedicineEnabled && Consultation::where('status', PublishStatus::Published)->where('telemedicine_available', true)->exists(),
            ],
            'exam' => [
                'id' => 'exam',
                'name' => 'Exame',
                'label' => 'Exames Clínicos',
                'description' => 'Exames laboratoriais e imagem',
                'svg_path' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                'enabled' => (bool) ($settings->exams_enabled ?? true),
                'has_records' => Exam::where('status', PublishStatus::Published)->exists(),
                'supports_online' => false,
            ],
            'combo' => [
                'id' => 'combo',
                'name' => 'Combo',
                'label' => 'Combos & Check-ups',
                'description' => 'Pacotes preventivos com desconto',
                'svg_path' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
                'enabled' => (bool) ($settings->combos_enabled ?? true),
                'has_records' => Combo::where('status', PublishStatus::Published)->exists(),
                'supports_online' => false,
            ],
            'therapy' => [
                'id' => 'therapy',
                'name' => 'Terapia',
                'label' => 'Terapias & Reabilitação',
                'description' => 'Fisioterapia, fonoaudiologia e mais',
                'svg_path' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
                'enabled' => (bool) ($settings->therapies_enabled ?? true),
                'has_records' => Therapy::where('status', PublishStatus::Published)->exists(),
                'supports_online' => false,
            ],
            'dentistry' => [
                'id' => 'dentistry',
                'name' => 'Odontologia',
                'label' => 'Odontologia',
                'description' => 'Tratamento bucal e ortodontia',
                'svg_path' => 'M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                'enabled' => (bool) ($settings->dentistry_enabled ?? true),
                'has_records' => Dentistry::where('status', PublishStatus::Published)->exists(),
                'supports_online' => false,
            ],
        ];

        $categories = collect($categoriesConfig)
            ->filter(fn (array $c): bool => $c['enabled'] && $c['has_records'])
            ->values()
            ->all();

        return view('site.appointment', compact(
            'settings',
            'page',
            'categories',
            'hasConvenios',
            'units',
            'unitsData',
            'hasUnits',
            'initialUnit',
            'telemedicineEnabled'
        ));
    }

    public function getConvenios(Request $request): JsonResponse
    {
        $settings = SiteSetting::current();
        if (! ($settings->online_booking_enabled ?? true)) {
            abort(404);
        }

        Professional::deactivateExpiredOnlineBookings();

        if (! ($settings->convenios_enabled ?? true)) {
            return response()->json(['convenios' => []]);
        }

        $attendanceModality = (string) $request->input('attendance_modality', 'in_person');
        $unitId = $attendanceModality !== 'online' && ($settings->units_enabled ?? true) && $request->input('unit_id')
            ? (int) $request->input('unit_id')
            : null;

        $convenios = Convenio::query()
            ->where('is_active', true)
            ->whereHas('professionals', function ($q) use ($unitId, $attendanceModality): void {
                $q->availableForOnlineBooking()
                    ->whereIn('attendance_mode', ['convenio', 'both'])
                    ->forModality($attendanceModality)
                    ->when($unitId, fn ($uq) => $uq->forClinicUnit($unitId));
            })
            ->orderBy('order')
            ->orderBy('name')
            ->get(['id', 'name', 'logo_path'])
            ->map(fn (Convenio $c): array => [
                'id' => $c->id,
                'name' => $c->name,
                'logo_url' => $c->logo_path ? asset('storage/'.$c->logo_path) : null,
            ]);

        return response()->json(['convenios' => $convenios]);
    }

    public function getAtendimentos(Request $request): JsonResponse
    {
        $settings = SiteSetting::current();
        if (! ($settings->online_booking_enabled ?? true)) {
            abort(404);
        }

        Professional::deactivateExpiredOnlineBookings();

        $category = (string) $request->input('categoria');
        $modality = (string) $request->input('modalidade', 'particular');
        $attendanceModality = (string) $request->input('attendance_modality', 'in_person');
        $convenioId = $request->input('convenio_id') ? (int) $request->input('convenio_id') : null;
        $unitId = $attendanceModality !== 'online' && ($settings->units_enabled ?? true) && $request->input('unit_id')
            ? (int) $request->input('unit_id')
            : null;

        // Atendimento online suporta exclusivamente consultas médicas
        if ($attendanceModality === 'online' && $category !== 'consultation') {
            return response()->json(['items' => []]);
        }

        // Identifica quais IDs de atendimento possuem profissional ativo, online e compatível com a modalidade e unidade
        $profQuery = Professional::with('bookables')
            ->availableForOnlineBooking()
            ->forModality($attendanceModality)
            ->when($unitId, fn ($q) => $q->forClinicUnit($unitId));

        if ($modality === 'convenio') {
            $profQuery->whereIn('attendance_mode', ['both', 'convenio']);
            if ($convenioId) {
                $profQuery->whereHas('convenios', fn ($cq) => $cq->where('convenios.id', $convenioId));
            }
        } else {
            $profQuery->where(function ($q): void {
                $q->whereNull('attendance_mode')
                    ->orWhereIn('attendance_mode', ['both', 'particular']);
            });
        }

        $hasCategoryProfessionals = Professional::query()
            ->availableForOnlineBooking()
            ->where(function ($q) use ($category): void {
                $q->where('category', $category)
                    ->orWhereHas('bookables', fn ($bq) => $bq->where('bookable_type', $category));
            })
            ->exists();

        $activeBookableIds = null;
        if ($modality === 'convenio' || $unitId || $hasCategoryProfessionals) {
            $activeBookableIds = $profQuery->where(function ($q) use ($category): void {
                $q->where('category', $category)
                    ->orWhereHas('bookables', fn ($bq) => $bq->where('bookable_type', $category));
            })->get()->flatMap(function (Professional $p) use ($category): array {
                $ids = [];
                $pCat = $p->category?->value ?? (string) $p->category;
                if ($pCat === $category && $p->bookable_id) {
                    $ids[] = (int) $p->bookable_id;
                }
                foreach ($p->bookables as $b) {
                    if ($b->bookable_type === $category) {
                        $ids[] = (int) $b->bookable_id;
                    }
                }

                return $ids;
            })->filter()->unique()->values()->all();
        }

        $globalShowPrices = (bool) ($settings->show_prices_on_site ?? true);
        $categoryShowPrices = match ($category) {
            'consultation' => (bool) ($settings->show_consultation_prices ?? true),
            'exam' => (bool) ($settings->show_exam_prices ?? true),
            'combo' => (bool) ($settings->show_combo_prices ?? true),
            'therapy' => (bool) ($settings->show_therapy_prices ?? true),
            'dentistry' => (bool) ($settings->show_dentistry_prices ?? true),
            default => true,
        };

        $formatPrice = function ($item) use ($modality, $attendanceModality, $globalShowPrices, $categoryShowPrices): ?string {
            if (! $globalShowPrices || ! $categoryShowPrices || ! ($item->show_price ?? true)) {
                return null;
            }

            if ($modality === 'convenio') {
                if (! is_null($item->convenio_price) && (float) $item->convenio_price > 0) {
                    return 'R$ '.number_format((float) $item->convenio_price, 2, ',', '.').' (Convênio)';
                }
                if (! is_null($item->convenio_price) && (float) $item->convenio_price === 0.0) {
                    return 'Cobertura Integral';
                }

                return 'Consulte Coparticipação';
            }

            $basePrice = ($attendanceModality === 'online' && isset($item->telemedicine_price) && ! is_null($item->telemedicine_price))
                ? $item->telemedicine_price
                : $item->price;

            return $basePrice ? 'R$ '.number_format((float) $basePrice, 2, ',', '.') : null;
        };

        $items = match ($category) {
            'consultation' => Consultation::query()
                ->where('status', PublishStatus::Published)
                ->when($attendanceModality === 'online', function ($q) use ($activeBookableIds): void {
                    $q->where(function ($sub) use ($activeBookableIds): void {
                        $sub->where('telemedicine_available', true);
                        if (! empty($activeBookableIds)) {
                            $sub->orWhereIn('id', $activeBookableIds);
                        }
                    });
                })
                ->when(is_array($activeBookableIds), fn ($q) => $q->whereIn('id', $activeBookableIds))
                ->orderBy('title')
                ->get()
                ->map(fn (Consultation $c): array => [
                    'id' => $c->id,
                    'title' => $c->title,
                    'specialty' => null,
                    'price' => $formatPrice($c),
                ]),
            'exam' => Exam::query()
                ->where('status', PublishStatus::Published)
                ->when(is_array($activeBookableIds), fn ($q) => $q->whereIn('id', $activeBookableIds))
                ->orderBy('title')
                ->get()
                ->map(fn (Exam $e): array => [
                    'id' => $e->id,
                    'title' => $e->specialty ? "{$e->title} ({$e->specialty})" : $e->title,
                    'specialty' => $e->specialty,
                    'price' => $formatPrice($e),
                ]),
            'combo' => Combo::query()
                ->where('status', PublishStatus::Published)
                ->when(is_array($activeBookableIds), fn ($q) => $q->whereIn('id', $activeBookableIds))
                ->orderBy('title')
                ->get()
                ->map(fn (Combo $c): array => [
                    'id' => $c->id,
                    'title' => $c->specialty ? "{$c->title} ({$c->specialty})" : $c->title,
                    'specialty' => $c->specialty,
                    'price' => $formatPrice($c),
                ]),
            'therapy' => Therapy::query()
                ->where('status', PublishStatus::Published)
                ->when(is_array($activeBookableIds), fn ($q) => $q->whereIn('id', $activeBookableIds))
                ->orderBy('title')
                ->get()
                ->map(fn (Therapy $t): array => [
                    'id' => $t->id,
                    'title' => $t->specialty ? "{$t->title} ({$t->specialty})" : $t->title,
                    'specialty' => $t->specialty,
                    'price' => $formatPrice($t),
                ]),
            'dentistry' => Dentistry::query()
                ->where('status', PublishStatus::Published)
                ->when(is_array($activeBookableIds), fn ($q) => $q->whereIn('id', $activeBookableIds))
                ->orderBy('title')
                ->get()
                ->map(fn (Dentistry $d): array => [
                    'id' => $d->id,
                    'title' => $d->specialty ? "{$d->title} ({$d->specialty})" : $d->title,
                    'specialty' => $d->specialty,
                    'price' => $formatPrice($d),
                ]),
            default => collect(),
        };

        return response()->json(['items' => $items]);
    }

    public function getProfessionals(Request $request): JsonResponse
    {
        $settings = SiteSetting::current();
        if (! ($settings->online_booking_enabled ?? true)) {
            abort(404);
        }

        Professional::deactivateExpiredOnlineBookings();

        $category = (string) $request->input('categoria');
        $bookableId = (int) $request->input('bookable_id');
        $modality = (string) $request->input('modalidade', 'particular');
        $attendanceModality = (string) $request->input('attendance_modality', 'in_person');
        $convenioId = $request->input('convenio_id') ? (int) $request->input('convenio_id') : null;
        $unitId = $attendanceModality !== 'online' && ($settings->units_enabled ?? true) && $request->input('unit_id')
            ? (int) $request->input('unit_id')
            : null;

        $query = Professional::with('teamMember')
            ->availableForOnlineBooking()
            ->forModality($attendanceModality)
            ->when($unitId, fn ($q) => $q->forClinicUnit($unitId));

        if ($modality === 'convenio') {
            $query->whereIn('attendance_mode', ['both', 'convenio']);
            if ($convenioId) {
                $query->whereHas('convenios', fn ($cq) => $cq->where('convenios.id', $convenioId));
            }
        } else {
            $query->where(function ($q): void {
                $q->whereNull('attendance_mode')
                    ->orWhereIn('attendance_mode', ['both', 'particular']);
            });
        }

        $professionals = $query->where(function ($q) use ($category, $bookableId): void {
            $q->where(function ($sub) use ($category, $bookableId): void {
                $sub->where('category', $category)
                    ->where('bookable_id', $bookableId);
            })->orWhereHas('bookables', function ($sub) use ($category, $bookableId): void {
                $sub->where('bookable_type', $category)
                    ->where('bookable_id', $bookableId);
            });
        })
            ->get();

        $grouped = $professionals->groupBy(fn (Professional $p) => $p->team_member_id ? 'tm_'.$p->team_member_id : 'prof_'.$p->id)->map(function ($group) {
            /** @var Collection<int, Professional> $group */
            $primary = $group->first();
            $teamMember = $primary->teamMember;
            $groupProfIds = $group->pluck('id')->all();

            $minDates = $group->map(fn (Professional $p) => $p->start_date ? max(now()->format('Y-m-d'), $p->start_date->format('Y-m-d')) : now()->format('Y-m-d'))->all();
            $minDate = ! empty($minDates) ? min($minDates) : now()->format('Y-m-d');

            $hasIndefinite = $group->contains(fn (Professional $p) => is_null($p->end_date) && is_null($p->max_days_ahead));
            $maxDate = null;
            if (! $hasIndefinite) {
                $maxDates = $group->map(fn (Professional $p) => $p->end_date ? $p->end_date->format('Y-m-d') : ($p->max_days_ahead ? now()->addDays($p->max_days_ahead)->format('Y-m-d') : null))->filter()->all();
                $maxDate = ! empty($maxDates) ? max($maxDates) : null;
            }

            // Considera também horários extras cadastrados para os profissionais do grupo ou globais
            $latestExtraException = ScheduleException::query()
                ->where(function ($q) use ($groupProfIds): void {
                    $q->whereNull('professional_id')
                        ->orWhereIn('professional_id', $groupProfIds);
                })
                ->where('type', ScheduleExceptionType::Extra->value)
                ->where('ends_at', '>=', now())
                ->max('ends_at');

            if ($latestExtraException) {
                $extraEndDateStr = Carbon::parse($latestExtraException)->format('Y-m-d');
                if (! is_null($maxDate)) {
                    $maxDate = max($maxDate, $extraEndDateStr);
                }
            }

            $hideOnline = $group->contains(fn (Professional $p) => (bool) $p->hide_professional_online);
            $hasNamedMember = ! is_null($primary->team_member_id) && ! $hideOnline;

            return [
                'id' => $primary->id,
                'team_member_id' => $primary->team_member_id,
                'name' => $hasNamedMember ? ($teamMember?->name ?? '') : '',
                'has_team_member' => $hasNamedMember,
                'hide_professional_online' => $hideOnline,
                'role_title' => $hasNamedMember ? ($teamMember?->role_title ?? '') : '',
                'registration' => $hasNamedMember ? ($teamMember?->registration_number ?? '') : '',
                'photo_url' => $hasNamedMember && $teamMember?->photo_path ? asset('storage/'.$teamMember->photo_path) : null,
                'min_date' => $minDate,
                'max_date' => $maxDate,
            ];
        })->values();

        return response()->json(['professionals' => $grouped]);
    }

    public function availableSlots(Request $request, ScheduleService $scheduleService): JsonResponse
    {
        $settings = SiteSetting::current();
        if (! ($settings->online_booking_enabled ?? true)) {
            abort(404);
        }

        Professional::deactivateExpiredOnlineBookings();

        $request->validate([
            'professional_id' => ['required', 'integer', 'exists:professionals,id'],
            'date' => ['required', 'date_format:Y-m-d'],
            'categoria' => ['nullable', 'string', 'in:consultation,exam,combo,therapy,dentistry'],
            'bookable_id' => ['nullable', 'integer'],
            'modalidade' => ['nullable', 'string', 'in:particular,convenio'],
            'attendance_modality' => ['nullable', 'string', 'in:in_person,online'],
            'convenio_id' => ['nullable', 'integer', 'exists:convenios,id'],
            'unit_id' => ['nullable', 'integer', 'exists:clinic_units,id'],
        ]);

        $settings = SiteSetting::current();
        $modality = (string) $request->input('modalidade', 'particular');
        $attendanceModality = (string) $request->input('attendance_modality', 'in_person');
        $convenioId = $request->input('convenio_id') ? (int) $request->input('convenio_id') : null;
        $unitId = $attendanceModality !== 'online' && ($settings->units_enabled ?? true) && $request->input('unit_id')
            ? (int) $request->input('unit_id')
            : null;

        $slots = $scheduleService->getAvailableSlots(
            (int) $request->input('professional_id'),
            (string) $request->input('date'),
            $request->input('categoria'),
            $request->input('bookable_id') ? (int) $request->input('bookable_id') : null,
            onlineOnly: true,
            modality: $modality,
            convenioId: $convenioId,
            unitId: $unitId,
            attendanceModality: $attendanceModality,
        );

        return response()->json([
            'slots' => $slots,
        ]);
    }

    public function store(Request $request, ScheduleService $scheduleService, TurnstileService $turnstile): RedirectResponse
    {
        $settings = SiteSetting::current();
        if (! ($settings->online_booking_enabled ?? true)) {
            abort(404);
        }

        $attendanceModality = (string) $request->input('attendance_modality', 'in_person');
        if ($attendanceModality === 'online' && ! ($settings->telemedicine_enabled ?? true)) {
            abort(404);
        }

        $isOnline = $attendanceModality === 'online';
        $requiresUnit = ! $isOnline && ClinicUnit::shouldDisplayOnSite($settings);

        $request->validate([
            'attendance_modality' => ['nullable', 'string', 'in:in_person,online'],
            'unit_id' => [$requiresUnit ? 'required' : 'nullable', 'integer', 'exists:clinic_units,id'],
            'modalidade' => ['required', 'string', 'in:particular,convenio'],
            'convenio_id' => ['nullable', 'required_if:modalidade,convenio', 'integer', 'exists:convenios,id'],
            'professional_id' => ['required', 'integer', 'exists:professionals,id'],
            'bookable_type' => ['required', 'string', 'in:consultation,exam,combo,therapy,dentistry'],
            'bookable_id' => ['required', 'integer'],
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
            'patient_name' => ['required', 'string', 'max:255'],
            'patient_phone' => ['required', 'string', 'max:50'],
            'patient_email' => ['required', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'consent' => ['required', 'accepted'],
            'telemedicine_consent' => [$isOnline ? 'required' : 'nullable', $isOnline ? 'accepted' : 'nullable'],
            'cf-turnstile-response' => ['nullable', 'string'],
        ], [
            'modalidade.required' => 'Por favor, selecione a modalidade do atendimento (Particular ou Convênio).',
            'consent.accepted' => 'É obrigatório aceitar os termos de consentimento e privacidade para realizar o agendamento.',
            'telemedicine_consent.accepted' => 'É obrigatório aceitar o Termo de Consentimento para Telemedicina (CFM nº 2.314/2022).',
            'convenio_id.required_if' => 'Por favor, selecione o seu convênio.',
            'unit_id.required' => 'Por favor, selecione a unidade de atendimento.',
        ]);

        if (! $turnstile->verify($request->input('cf-turnstile-response'), $request->ip())) {
            return back()->withInput()->withErrors([
                'turnstile' => 'Validação anti-spam falhou. Por favor, tente novamente.',
            ]);
        }

        $unitId = ($requiresUnit && $request->input('unit_id')) ? (int) $request->input('unit_id') : null;
        $modality = (string) $request->input('modalidade', 'particular');
        $convenioId = ($modality === 'convenio' && $request->input('convenio_id')) ? (int) $request->input('convenio_id') : null;
        $requestedProfessionalId = (int) $request->input('professional_id');
        $dateString = (string) $request->input('date');
        $timeString = (string) $request->input('time');
        $bookableType = (string) $request->input('bookable_type');
        $bookableId = (int) $request->input('bookable_id');

        $baseProfessional = Professional::findOrFail($requestedProfessionalId);
        $teamMemberId = $baseProfessional->team_member_id;

        // Localiza qual dos cadastros de disponibilidade do médico forneceu o horário selecionado
        $professional = $scheduleService->findMatchingProfessionalForSlot(
            $teamMemberId,
            $dateString,
            $timeString,
            $bookableType,
            $bookableId,
            onlineOnly: true,
            modality: $modality,
            convenioId: $convenioId,
            unitId: $unitId,
            fallbackProfessionalId: $baseProfessional->id,
            attendanceModality: $isOnline ? 'online' : 'in_person',
        ) ?? $baseProfessional;

        if ($isOnline && ! $professional->supportsOnline()) {
            return back()->withInput()->withErrors([
                'schedule' => 'O profissional selecionado não realiza atendimento por Consulta Online nesta disponibilidade.',
            ]);
        }

        if (! $isOnline && ! $professional->supportsInPerson()) {
            return back()->withInput()->withErrors([
                'schedule' => 'O profissional selecionado atende apenas por Consulta Online nesta disponibilidade.',
            ]);
        }

        if (! $isOnline && $unitId && ! $professional->acceptsClinicUnit($unitId)) {
            return back()->withInput()->withErrors([
                'schedule' => 'O profissional selecionado não atende na unidade escolhida nesta disponibilidade.',
            ]);
        }

        if ($modality === 'convenio' && $convenioId && ! $professional->acceptsConvenio($convenioId)) {
            return back()->withInput()->withErrors([
                'schedule' => 'O profissional selecionado não atende o convênio escolhido nesta disponibilidade.',
            ]);
        }

        $professionalId = $professional->id;
        $startsAt = Carbon::parse($dateString.' '.$timeString);

        $attendanceTypeValue = $professional->attendance_type instanceof AttendanceType
            ? $professional->attendance_type->value
            : ($professional->attendance_type?->value ?? (string) $professional->attendance_type);

        if ($attendanceTypeValue === 'continuous' && $professional->continuous_slots && $professional->start_time && $professional->end_time) {
            $windowStart = Carbon::parse($dateString.' '.$professional->start_time);
            $windowEnd = Carbon::parse($dateString.' '.$professional->end_time);
            $totalMinutes = abs((int) $windowStart->diffInMinutes($windowEnd));
            $stepMinutes = max(5, (int) floor($totalMinutes / $professional->continuous_slots));
            $slotDuration = max(5, $stepMinutes - (int) ($professional->buffer_minutes ?? 0));
            $endsAt = $startsAt->copy()->addMinutes($slotDuration);
            $conflictEnd = $startsAt->copy()->addMinutes($stepMinutes);
        } else {
            $slotMinutes = max(5, (int) ($professional->slot_minutes ?? 30));
            $endsAt = $startsAt->copy()->addMinutes($slotMinutes);
            $conflictEnd = $endsAt->copy()->addMinutes((int) ($professional->buffer_minutes ?? 0));
        }

        $cancelTokenPlain = Str::random(40);
        $cancelTokenHash = hash('sha256', $cancelTokenPlain);

        // Todos os IDs de cadastro deste médico para impedir choque de agendamento
        $allDoctorProfessionalIds = $teamMemberId
            ? Professional::where('team_member_id', $teamMemberId)->pluck('id')->all()
            : [$professional->id];

        $meetingUrl = $isOnline ? $professional->telemedicine_room_url : null;
        $meetingInstructions = null;
        if ($isOnline) {
            $consultationInstructions = $bookableType === 'consultation'
                ? Consultation::where('id', $bookableId)->value('telemedicine_instructions')
                : null;
            $meetingInstructions = $consultationInstructions ?: $settings->telemedicine_instructions;
        }

        // Cálculo de sinal de agendamento (somente modalidade particular quando ativado nas configurações)
        $depositRequired = false;
        $depositAmountCents = Money::zero();
        $depositStatus = 'none';
        $depositExpiresAt = null;
        $initialAppointmentStatus = AppointmentStatus::Pending;

        if ($modality === 'particular' && (bool) ($settings->deposit_enabled ?? false)) {
            $depositService = app(DepositService::class);
            $dummyAppointment = new Appointment([
                'bookable_type' => $bookableType,
                'bookable_id' => $bookableId,
            ]);
            $bookableModel = $dummyAppointment->getBookableModel();

            $depositMoney = $depositService->calculateDeposit($bookableModel, $settings);
            if ($depositMoney->isPositive()) {
                $depositRequired = true;
                $depositAmountCents = $depositMoney;
                $depositStatus = 'pending';
                $depositExpiresAt = $depositService->calculateExpiration($startsAt, $settings);
                $initialAppointmentStatus = AppointmentStatus::AwaitingDeposit;
            }
        }

        try {
            DB::transaction(function () use (
                $request,
                $unitId,
                $convenioId,
                $professionalId,
                $allDoctorProfessionalIds,
                $startsAt,
                $endsAt,
                $conflictEnd,
                $cancelTokenHash,
                $isOnline,
                $meetingUrl,
                $meetingInstructions,
                $depositRequired,
                $depositAmountCents,
                $depositStatus,
                $depositExpiresAt,
                $initialAppointmentStatus
            ): void {
                // Bloqueio pessimista contra concorrência e agendamento duplo para o médico
                $conflict = Appointment::query()
                    ->whereIn('professional_id', $allDoctorProfessionalIds)
                    ->where('status', '!=', AppointmentStatus::Cancelled->value)
                    ->where(function ($query) use ($startsAt, $conflictEnd): void {
                        $query->where('starts_at', '<', $conflictEnd)
                            ->where('ends_at', '>', $startsAt);
                    })
                    ->lockForUpdate()
                    ->exists();

                if ($conflict) {
                    throw new \RuntimeException('O horário selecionado acabou de ser reservado por outro paciente. Por favor, escolha outro horário.');
                }

                Appointment::create([
                    'clinic_unit_id' => $unitId,
                    'convenio_id' => $convenioId,
                    'professional_id' => $professionalId,
                    'bookable_type' => $request->input('bookable_type'),
                    'bookable_id' => (int) $request->input('bookable_id'),
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                    'status' => $initialAppointmentStatus,
                    'modality' => $isOnline ? AttendanceModality::Online : AttendanceModality::InPerson,
                    'patient_name' => $request->input('patient_name'),
                    'patient_phone' => $request->input('patient_phone'),
                    'patient_email' => $request->input('patient_email'),
                    'notes' => $request->input('notes'),
                    'meeting_url' => $meetingUrl,
                    'meeting_instructions' => $meetingInstructions,
                    'cancel_token_hash' => $cancelTokenHash,
                    'consent_at' => now(),
                    'telemedicine_consent_at' => $isOnline ? now() : null,
                    'consent_text' => 'Consentimento fornecido para agendamento e contato sobre o atendimento.',
                    'ip_hash' => hash('sha256', (string) $request->ip()),
                    'deposit_required' => $depositRequired,
                    'deposit_amount_cents' => $depositAmountCents,
                    'deposit_status' => $depositStatus,
                    'deposit_expires_at' => $depositExpiresAt,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors([
                'schedule' => $e->getMessage(),
            ]);
        }

        return redirect()->route('agendamento.confirmado', [
            'token' => $cancelTokenPlain,
        ]);
    }

    public function confirmed(Request $request, ?string $code = null): View|RedirectResponse
    {
        $settings = SiteSetting::current();
        $hasUnits = ClinicUnit::shouldDisplayOnSite($settings);

        $identifier = trim((string) ($code ?? $request->query('token') ?? $request->query('codigo') ?? $request->query('code') ?? ''));

        $appointment = null;
        if (! empty($identifier)) {
            $tokenHash = hash('sha256', $identifier);

            $appointment = Appointment::with(['professional.teamMember', 'clinicUnit', 'convenio'])
                ->where('cancel_token_hash', $tokenHash)
                ->orWhere('verification_code', $identifier)
                ->first();
        }

        if (! $appointment) {
            return redirect()->route('agendamento')->with('error', 'Agendamento não encontrado ou link de confirmação inválido.');
        }

        return view('site.appointment-confirmed', compact('settings', 'hasUnits', 'appointment'));
    }

    public function showConfirm(string $token): View
    {
        $settings = SiteSetting::current();
        $hasUnits = ClinicUnit::shouldDisplayOnSite($settings);

        $appointment = Appointment::with(['professional.teamMember', 'clinicUnit', 'convenio'])
            ->where('confirmation_token', $token)
            ->firstOrFail();

        $canConfirm = $appointment->canBeConfirmedByPatient();
        $isExpired = $appointment->status === AppointmentStatus::Pending
            && $appointment->starts_at
            && now()->gt($appointment->starts_at->copy()->subHours(24));

        return view('site.appointment-confirm', compact(
            'settings',
            'hasUnits',
            'appointment',
            'canConfirm',
            'isExpired'
        ));
    }

    public function confirm(Request $request, string $token, TurnstileService $turnstile): RedirectResponse
    {
        $appointment = Appointment::where('confirmation_token', $token)->firstOrFail();

        // Honeypot contra robôs automatizados
        if (filled($request->input('website'))) {
            return back()->withErrors([
                'security' => 'Solicitação inválida detectada.',
            ]);
        }

        if ($appointment->status === AppointmentStatus::Confirmed) {
            return redirect()->route('agendamento.confirmar', ['token' => $token])
                ->with('confirmed_success', 'Este agendamento já foi confirmado.');
        }

        if ($appointment->status === AppointmentStatus::Cancelled) {
            return back()->withErrors([
                'status' => 'Este agendamento foi cancelado e não pode mais ser confirmado.',
            ]);
        }

        if (! $appointment->canBeConfirmedByPatient()) {
            return back()->withErrors([
                'deadline' => 'O prazo para confirmação automática (até 24h antes do atendimento) já expirou. Entre em contato com a clínica.',
            ]);
        }

        $request->validate([
            'cf-turnstile-response' => ['nullable', 'string'],
        ]);

        if (! $turnstile->verify($request->input('cf-turnstile-response'), $request->ip())) {
            return back()->withErrors([
                'turnstile' => 'Validação anti-spam falhou. Por favor, complete a verificação e tente novamente.',
            ]);
        }

        $appointment->update([
            'status' => AppointmentStatus::Confirmed,
            'confirmed_at' => now(),
            'confirmation_ip_hash' => hash('sha256', (string) $request->ip()),
        ]);

        return redirect()->route('agendamento.confirmar', ['token' => $token])
            ->with('confirmed_success', 'Seu agendamento foi confirmado com sucesso!');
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

        $depositRefundInfo = null;
        if ($appointment->deposit_required && $appointment->deposit_status === 'paid') {
            $depositService = app(DepositService::class);
            $depositRefundInfo = $depositService->processCancellation($appointment, 'Cancelamento solicitado pelo paciente pelo link seguro');
        } else {
            $appointment->update([
                'status' => AppointmentStatus::Cancelled,
            ]);
        }

        return view('site.appointment-cancelled', [
            'settings' => $settings,
            'alreadyCancelled' => false,
            'appointment' => $appointment,
            'depositRefundInfo' => $depositRefundInfo,
        ]);
    }
}
