<?php

declare(strict_types=1);

namespace App\Filament\Resources\Appointments\Schemas;

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceModality;
use App\Enums\PaymentStatus;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\ClinicUnit;
use App\Models\Professional;
use App\Services\ScheduleService;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class AppointmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('AppointmentTabs')
                    ->tabs([
                        // Aba 1: Tipo de agendamento e atendimento disponível
                        Tab::make('Atendimento')
                            ->icon(Heroicon::OutlinedCalendar)
                            ->schema([
                                Grid::make(3)->schema([
                                    TextInput::make('verification_code')
                                        ->label('Código do Agendamento')
                                        ->disabled()
                                        ->dehydrated()
                                        ->default(fn (): string => Appointment::generateVerificationCode())
                                        ->helperText('Código único gerado automaticamente para identificação e verificação do atendimento.')
                                        ->maxLength(32),

                                    Select::make('status')
                                        ->label('Status do Agendamento')
                                        ->options(AppointmentStatus::class)
                                        ->default(AppointmentStatus::Pending->value)
                                        ->required(),

                                    Select::make('modality')
                                        ->label('Canal de Atendimento')
                                        ->options(AttendanceModality::class)
                                        ->default(AttendanceModality::InPerson->value)
                                        ->live()
                                        ->required(),
                                ]),

                                Select::make('clinic_unit_id')
                                    ->label('Unidade de Atendimento')
                                    ->placeholder('Selecione a unidade da clínica...')
                                    ->relationship(
                                        name: 'clinicUnit',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: function ($query) {
                                            ClinicUnit::syncHeadquarters();

                                            return $query->where('is_active', true)->orderByDesc('is_headquarters')->orderBy('order')->orderBy('name');
                                        },
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->nullable()
                                    ->visible(fn (callable $get): bool => ClinicUnit::hasRegisteredUnits() && ($get('modality') !== AttendanceModality::Online->value))
                                    ->helperText('Selecione a unidade (Unidade Matriz ou filial) onde o atendimento será realizado.')
                                    ->afterStateUpdated(function (callable $set, callable $get, string $operation, ?int $state): void {
                                        if ($operation === 'create' && $state) {
                                            $date = $get('appointment_date') ? Carbon::parse($get('appointment_date')) : now();
                                            $set('verification_code', Appointment::generateVerificationCode((int) $state, $date));
                                        }

                                        $set('bookable_id', null);
                                        $set('professional_id', null);
                                        $set('appointment_date', null);
                                        $set('appointment_time', null);
                                        $set('starts_at', null);
                                        $set('ends_at', null);
                                    })
                                    ->columnSpanFull(),

                                Select::make('convenio_id')
                                    ->label('Modalidade / Convênio')
                                    ->placeholder('Atendimento Particular (Sem Convênio)')
                                    ->relationship(
                                        name: 'convenio',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn ($query) => $query->where('is_active', true)->orderBy('order')->orderBy('name'),
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->nullable()
                                    ->helperText('Deixe vazio para atendimento Particular ou selecione o Convênio do paciente.')
                                    ->afterStateUpdated(function (callable $set): void {
                                        $set('bookable_id', null);
                                        $set('professional_id', null);
                                        $set('appointment_date', null);
                                        $set('appointment_time', null);
                                        $set('starts_at', null);
                                        $set('ends_at', null);
                                    })
                                    ->columnSpanFull(),

                                Grid::make(2)->schema([
                                    Select::make('bookable_type')
                                        ->label('Tipo de Agendamento')
                                        ->placeholder('Selecione o tipo de agendamento...')
                                        ->options([
                                            'consultation' => 'Consulta',
                                            'exam' => 'Exame',
                                            'combo' => 'Combo',
                                            'therapy' => 'Terapia',
                                            'dentistry' => 'Odontologia',
                                        ])
                                        ->live()
                                        ->required()
                                        ->afterStateUpdated(function (callable $set): void {
                                            $set('bookable_id', null);
                                            $set('professional_id', null);
                                            $set('appointment_date', null);
                                            $set('appointment_time', null);
                                            $set('starts_at', null);
                                            $set('ends_at', null);
                                        }),

                                    Select::make('bookable_id')
                                        ->label('Especialidade')
                                        ->placeholder(fn (callable $get): string => blank($get('bookable_type')) ? 'Selecione o tipo de agendamento primeiro...' : 'Selecione a especialidade...')
                                        ->options(fn (callable $get): array => Professional::getActiveBookablesForCategory($get('bookable_type')))
                                        ->searchable()
                                        ->preload()
                                        ->disabled(fn (callable $get): bool => blank($get('bookable_type')))
                                        ->required()
                                        ->live()
                                        ->afterStateUpdated(function (callable $get, callable $set, ?int $state): void {
                                            $bookableType = $get('bookable_type');
                                            $unitId = $get('clinic_unit_id') ? (int) $get('clinic_unit_id') : null;
                                            if ($bookableType && $state) {
                                                $matchedProfessionals = Professional::query()
                                                    ->where('is_active', true)
                                                    ->when($unitId, fn ($q) => $q->forClinicUnit($unitId))
                                                    ->where(function ($q) use ($bookableType, $state): void {
                                                        $q->where(function ($sub) use ($bookableType, $state): void {
                                                            $sub->where('category', $bookableType)
                                                                ->where('bookable_id', $state);
                                                        })->orWhereHas('bookables', function ($sub) use ($bookableType, $state): void {
                                                            $sub->where('bookable_type', $bookableType)
                                                                ->where('bookable_id', $state);
                                                        });
                                                    })
                                                    ->get();

                                                if ($matchedProfessionals->isNotEmpty()) {
                                                    $set('professional_id', $matchedProfessionals->first()->id);
                                                } else {
                                                    $set('professional_id', null);
                                                }
                                            } else {
                                                $set('professional_id', null);
                                            }

                                            $set('appointment_date', null);
                                            $set('appointment_time', null);
                                            $set('starts_at', null);
                                            $set('ends_at', null);
                                        }),
                                ]),

                                Select::make('professional_id')
                                    ->label('Médico / Profissional Responsável')
                                    ->placeholder(fn (callable $get): string => blank($get('bookable_id')) ? 'Selecione o atendimento primeiro...' : 'Selecione o profissional...')
                                    ->options(function (callable $get, ?Appointment $record): array {
                                        $bookableType = $get('bookable_type');
                                        $bookableId = $get('bookable_id');
                                        $convenioId = $get('convenio_id') ? (int) $get('convenio_id') : null;
                                        $unitId = $get('clinic_unit_id') ? (int) $get('clinic_unit_id') : null;

                                        $query = Professional::query()
                                            ->with('teamMember')
                                            ->where('is_active', true)
                                            ->when($unitId, fn ($q) => $q->forClinicUnit($unitId));

                                        if ($convenioId) {
                                            $query->whereIn('attendance_mode', ['both', 'convenio'])
                                                ->whereHas('convenios', fn ($cq) => $cq->where('convenios.id', $convenioId));
                                        } else {
                                            $query->where(function ($q): void {
                                                $q->whereNull('attendance_mode')
                                                    ->orWhereIn('attendance_mode', ['both', 'particular']);
                                            });
                                        }

                                        if ($bookableType && $bookableId) {
                                            $query->where(function ($q) use ($bookableType, $bookableId): void {
                                                $q->where(function ($sub) use ($bookableType, $bookableId): void {
                                                    $sub->where('category', $bookableType)
                                                        ->where('bookable_id', $bookableId);
                                                })->orWhereHas('bookables', function ($sub) use ($bookableType, $bookableId): void {
                                                    $sub->where('bookable_type', $bookableType)
                                                        ->where('bookable_id', $bookableId);
                                                });
                                            });
                                        }

                                        // Agrupa por team_member_id para carregar um único item por profissional,
                                        // mantendo disponibilidades sem profissional como itens independentes
                                        $options = $query->get()
                                            ->groupBy(fn (Professional $p) => $p->team_member_id ? 'tm_'.$p->team_member_id : 'prof_'.$p->id)
                                            ->mapWithKeys(function ($group): array {
                                                /** @var Professional $p */
                                                $p = $group->first();
                                                $isOcultoOnline = $group->contains(fn (Professional $item): bool => (bool) $item->hide_professional_online);
                                                $indicadorOculto = $isOcultoOnline ? ' — [Oculto no site]' : '';

                                                if ($p->teamMember) {
                                                    $name = $p->teamMember->name;
                                                    $role = $p->teamMember->role_title ? " ({$p->teamMember->role_title})" : '';
                                                    $reg = $p->teamMember->registration_number ? " [{$p->teamMember->registration_number}]" : '';

                                                    return [$p->id => "{$name}{$role}{$reg}{$indicadorOculto}"];
                                                }

                                                return [$p->id => "Sem profissional vinculado — Disponibilidade #{$p->id}{$indicadorOculto}"];
                                            })
                                            ->all();

                                        // Em modo de edição, se o registro possuir um ID secundário daquele médico, mantém selecionável
                                        if ($record?->professional_id && ! isset($options[$record->professional_id])) {
                                            $recProf = Professional::with('teamMember')->find($record->professional_id);
                                            if ($recProf) {
                                                $isOcultoOnline = (bool) $recProf->hide_professional_online;
                                                $indicadorOculto = $isOcultoOnline ? ' — [Oculto no site]' : '';

                                                if ($recProf->teamMember) {
                                                    $name = $recProf->teamMember->name;
                                                    $role = $recProf->teamMember->role_title ? " ({$recProf->teamMember->role_title})" : '';
                                                    $reg = $recProf->teamMember->registration_number ? " [{$recProf->teamMember->registration_number}]" : '';
                                                    $options[$record->professional_id] = "{$name}{$role}{$reg}{$indicadorOculto}";
                                                } else {
                                                    $options[$record->professional_id] = "Sem profissional vinculado — Disponibilidade #{$recProf->id}{$indicadorOculto}";
                                                }
                                            }
                                        }

                                        return $options;
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->helperText(function (callable $get): ?string {
                                        $profId = $get('professional_id');
                                        if ($profId) {
                                            $prof = Professional::find($profId);
                                            if ($prof?->hide_professional_online) {
                                                return '⚠️ Este profissional está configurado como "Oculto no Agendamento Online" (não aparece para escolha de pacientes no site, mas pode ser agendado normalmente pelo painel).';
                                            }
                                        }

                                        return null;
                                    })
                                    ->afterStateUpdated(function (callable $set): void {
                                        $set('appointment_date', null);
                                        $set('appointment_time', null);
                                        $set('starts_at', null);
                                        $set('ends_at', null);
                                    })
                                    ->helperText('Identificado automaticamente a partir dos cadastros de Profissionais da Agenda para o atendimento selecionado.')
                                    ->columnSpanFull()
                                    ->required(),
                            ]),

                        // Aba 2: Data & Horário com apenas dois campos: Data do Agendamento e Horário Disponível
                        Tab::make('Data & Horário')
                            ->icon(Heroicon::OutlinedClock)
                            ->schema([
                                Grid::make(2)->schema([
                                    DatePicker::make('appointment_date')
                                        ->label('Data do Agendamento')
                                        ->placeholder('Selecione a data...')
                                        ->prefixIcon(Heroicon::OutlinedCalendar)
                                        ->displayFormat('d/m/Y')
                                        ->weekStartsOnSunday()
                                        ->native(false)
                                        ->closeOnDateSelection()
                                        ->live()
                                        ->dehydrated(false)
                                        ->afterStateHydrated(function (callable $set, ?Appointment $record): void {
                                            if ($record?->starts_at) {
                                                $set('appointment_date', $record->starts_at->format('Y-m-d'));
                                            }
                                        })
                                        ->minDate(fn (string $operation, ?Appointment $record): Carbon => ($operation === 'edit' && $record?->starts_at && $record->starts_at->lt(now()->startOfDay()))
                                            ? $record->starts_at->copy()->startOfDay()
                                            : now()->startOfDay()
                                        )
                                        ->helperText('Permite selecionar a partir da data atual em diante.')
                                        ->afterStateUpdated(function (callable $set, callable $get, string $operation, mixed $state): void {
                                            if ($operation === 'create' && filled($state)) {
                                                $unitId = $get('clinic_unit_id') ? (int) $get('clinic_unit_id') : null;
                                                $date = is_string($state) ? Carbon::parse($state) : $state;
                                                $set('verification_code', Appointment::generateVerificationCode($unitId, $date));
                                            }

                                            $set('appointment_time', null);
                                            $set('starts_at', null);
                                            $set('ends_at', null);
                                        })
                                        ->required(fn (string $operation): bool => $operation === 'create'),

                                    Select::make('appointment_time')
                                        ->label('Horário Disponível')
                                        ->placeholder(function (callable $get): string {
                                            if (blank($get('bookable_id'))) {
                                                return 'Selecione o atendimento na primeira aba...';
                                            }
                                            if (blank($get('appointment_date'))) {
                                                return 'Selecione a data do agendamento primeiro...';
                                            }

                                            return 'Selecione o horário disponível...';
                                        })
                                        ->options(function (callable $get, ?Appointment $record): array {
                                            $profId = self::resolveProfessionalId($get);
                                            $date = $get('appointment_date');
                                            $category = $get('bookable_type');
                                            $bookableId = $get('bookable_id') ? (int) $get('bookable_id') : null;
                                            $convenioId = $get('convenio_id') ? (int) $get('convenio_id') : null;
                                            $unitId = $get('clinic_unit_id') ? (int) $get('clinic_unit_id') : null;
                                            $modality = $convenioId ? 'convenio' : 'particular';

                                            if (! $profId || ! $date) {
                                                return [];
                                            }

                                            $dateStr = is_string($date) ? substr($date, 0, 10) : Carbon::parse($date)->format('Y-m-d');
                                            /** @var ScheduleService $scheduleService */
                                            $scheduleService = app(ScheduleService::class);
                                            $slots = $scheduleService->getAvailableSlots(
                                                $profId,
                                                $dateStr,
                                                $category,
                                                $bookableId,
                                                onlineOnly: false,
                                                modality: $modality,
                                                convenioId: $convenioId,
                                                unitId: $unitId,
                                            );

                                            $options = [];
                                            foreach ($slots as $slot) {
                                                $options[$slot] = "{$slot} (Disponível)";
                                            }

                                            // Em edição, assegura que o horário atual do agendamento continue selecionável
                                            if ($record?->starts_at && $record->starts_at->format('Y-m-d') === $dateStr) {
                                                $currentSlot = $record->starts_at->format('H:i');
                                                if (! isset($options[$currentSlot])) {
                                                    $options = array_merge([$currentSlot => "{$currentSlot} (Horário Atual deste Agendamento)"], $options);
                                                }
                                            }

                                            // Se houver um horário já selecionado no estado do formulário, garante sua presença nas opções
                                            $selectedTime = $get('appointment_time');
                                            if (filled($selectedTime) && ! isset($options[$selectedTime])) {
                                                $options[$selectedTime] = "{$selectedTime} (Horário Selecionado)";
                                            }

                                            return $options;
                                        })
                                        ->searchable()
                                        ->nullable()
                                        ->live()
                                        ->dehydrated(false)
                                        ->afterStateHydrated(function (callable $set, ?Appointment $record): void {
                                            if ($record?->starts_at) {
                                                $set('appointment_time', $record->starts_at->format('H:i'));
                                            }
                                        })
                                        ->afterStateUpdated(function (callable $get, callable $set, ?string $state): void {
                                            $date = $get('appointment_date');
                                            $profId = self::resolveProfessionalId($get);

                                            if (filled($date) && filled($state)) {
                                                $dateStr = is_string($date) ? substr($date, 0, 10) : Carbon::parse($date)->format('Y-m-d');
                                                $timeStr = substr($state, 0, 5);
                                                $startsAt = Carbon::parse("{$dateStr} {$timeStr}");
                                                $set('starts_at', $startsAt->format('Y-m-d H:i:s'));

                                                if ($profId && blank($get('professional_id'))) {
                                                    $set('professional_id', $profId);
                                                }

                                                $prof = $profId ? Professional::find($profId) : null;
                                                $duration = (int) ($prof?->slot_minutes ?? 30);
                                                if ($prof && $prof->attendance_type?->value === 'continuous' && $prof->continuous_slots && $prof->start_time && $prof->end_time) {
                                                    $startP = Carbon::parse($prof->start_time);
                                                    $endP = Carbon::parse($prof->end_time);
                                                    $total = abs((int) $startP->diffInMinutes($endP));
                                                    $duration = max(5, (int) floor($total / $prof->continuous_slots) - (int) ($prof->buffer_minutes ?? 0));
                                                }

                                                $endsAt = $startsAt->copy()->addMinutes($duration);
                                                $set('ends_at', $endsAt->format('Y-m-d H:i:s'));
                                            }
                                        })
                                        ->helperText('Horários disponíveis calculados automaticamente com base na agenda do atendimento selecionado.')
                                        ->required(fn (string $operation): bool => $operation === 'create'),
                                ]),

                                Hidden::make('starts_at')->dehydrated(),
                                Hidden::make('ends_at')->dehydrated(),
                            ]),

                        // Aba 3: Nome Completo, Celular/WhatsApp, Email e Observações ou Sintomas (Opcional)
                        Tab::make('Dados do Paciente')
                            ->icon(Heroicon::OutlinedUser)
                            ->schema([
                                Select::make('client_id')
                                    ->label('Buscar Cliente / Paciente Cadastrado')
                                    ->placeholder('Selecione ou busque por Nome, CPF ou Celular...')
                                    ->relationship('client', 'name')
                                    ->getOptionLabelFromRecordUsing(function (Client $record): string {
                                        $cpf = $record->formatted_cpf ? "CPF: {$record->formatted_cpf}" : 'CPF não informado';
                                        $email = filled($record->email) ? $record->email : 'Sem e-mail';

                                        return "{$record->name} — {$cpf} — {$email}";
                                    })
                                    ->searchable(['name', 'cpf', 'phone', 'email'])
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function (callable $set, ?int $state): void {
                                        if ($state) {
                                            $client = Client::find($state);
                                            if ($client) {
                                                $set('patient_name', $client->name);
                                                $set('patient_phone', $client->phone);
                                                if ($client->email) {
                                                    $set('patient_email', $client->email);
                                                }
                                            }
                                        }
                                    })
                                    ->helperText('Opcional: vincular um paciente cadastrado auto-preenche os campos abaixo.')
                                    ->columnSpanFull(),

                                Grid::make(2)->schema([
                                    TextInput::make('patient_name')
                                        ->label('Nome Completo')
                                        ->placeholder('Ex: Mariana Oliveira')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('patient_phone')
                                        ->label('Celular / WhatsApp')
                                        ->placeholder('(00) 00000-0000')
                                        ->tel()
                                        ->required()
                                        ->maxLength(50),
                                ]),

                                TextInput::make('patient_email')
                                    ->label('Email')
                                    ->placeholder('paciente@exemplo.com')
                                    ->email()
                                    ->required()
                                    ->maxLength(255),

                                Textarea::make('notes')
                                    ->label('Observações ou Sintomas (Opcional)')
                                    ->placeholder('Descreva os sintomas relatados pelo paciente, observações clínicas ou anotações internas da recepção...')
                                    ->rows(4)
                                    ->nullable()
                                    ->columnSpanFull(),
                            ]),

                        // Aba 4: Segurança & LGPD
                        Tab::make('Segurança & LGPD')
                            ->icon(Heroicon::OutlinedShieldCheck)
                            ->schema([
                                Grid::make(2)->schema([
                                    DateTimePicker::make('consent_at')
                                        ->label('Data e Hora do Consentimento LGPD')
                                        ->displayFormat('d/m/Y H:i:s')
                                        ->default(now())
                                        ->required(),

                                    TextInput::make('consent_text')
                                        ->label('Termo de Consentimento Aceito')
                                        ->default('Agendamento cadastrado internamente pelo painel administrativo.')
                                        ->required()
                                        ->maxLength(255),
                                ]),

                                Grid::make(2)->schema([
                                    TextInput::make('ip_hash')
                                        ->label('Hash do IP de Origem (Anonimizado)')
                                        ->disabled()
                                        ->dehydrated()
                                        ->default(fn (): string => hash('sha256', request()->ip() ?? '127.0.0.1'))
                                        ->maxLength(64),

                                    TextInput::make('cancel_token_hash')
                                        ->label('Hash do Token de Cancelamento / Acesso Seguro')
                                        ->disabled()
                                        ->dehydrated()
                                        ->default(fn (): string => hash('sha256', Str::random(40)))
                                        ->maxLength(64),
                                ]),
                            ]),

                        Tab::make('Telemedicina (Consulta Online)')
                            ->icon(Heroicon::OutlinedVideoCamera)
                            ->visible(function (callable $get): bool {
                                $mod = $get('modality');

                                return ($mod instanceof AttendanceModality ? $mod->value : (string) $mod) === AttendanceModality::Online->value;
                            })
                            ->schema([
                                TextInput::make('meeting_url')
                                    ->label('Link da Sala de Videochamada')
                                    ->placeholder('https://meet.google.com/xxx-xxxx-xxx')
                                    ->url()
                                    ->maxLength(500)
                                    ->helperText('Link da consulta online (Google Meet, Zoom, Jitsi, etc.) enviado ao paciente.')
                                    ->columnSpanFull(),

                                Textarea::make('meeting_instructions')
                                    ->label('Orientações de Acesso para o Paciente')
                                    ->rows(3)
                                    ->helperText('Instruções exibidas no comprovante de agendamento do paciente.')
                                    ->columnSpanFull(),

                                DateTimePicker::make('telemedicine_consent_at')
                                    ->label('Aceite do Termo de Telemedicina (CFM)')
                                    ->disabled()
                                    ->dehydrated(),
                            ]),

                        Tab::make('Financeiro')
                            ->icon(Heroicon::OutlinedBanknotes)
                            ->visible(function (): bool {
                                $user = auth()->user();

                                return $user !== null
                                    && $user->canAccessFinance()
                                    && ($user->isSuperAdmin() || $user->hasPermission('finance.view') || $user->hasPermission('receivables.view'));
                            })
                            ->schema([
                                Grid::make(3)->schema([
                                    TextInput::make('price_cents_display')
                                        ->label('Valor da Tabela')
                                        ->afterStateHydrated(function (TextInput $component, ?Appointment $record): void {
                                            $component->state($record?->price_cents ? $record->price_cents->format() : 'R$ 0,00');
                                        })
                                        ->dehydrated(false)
                                        ->disabled(),
                                    TextInput::make('discount_cents_display')
                                        ->label('Desconto')
                                        ->afterStateHydrated(function (TextInput $component, ?Appointment $record): void {
                                            $component->state($record?->discount_cents ? $record->discount_cents->format() : 'R$ 0,00');
                                        })
                                        ->dehydrated(false)
                                        ->disabled(),
                                    TextInput::make('final_price_cents_display')
                                        ->label('Valor Final')
                                        ->afterStateHydrated(function (TextInput $component, ?Appointment $record): void {
                                            $component->state($record?->final_price_cents ? $record->final_price_cents->format() : 'R$ 0,00');
                                        })
                                        ->dehydrated(false)
                                        ->disabled(),
                                ]),
                                Grid::make(2)->schema([
                                    Select::make('payment_status')
                                        ->label('Status de Pagamento')
                                        ->options(PaymentStatus::class)
                                        ->disabled(),
                                    TextInput::make('discount_reason')
                                        ->label('Motivo do Desconto')
                                        ->disabled(),
                                ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    /**
     * Resolve o ID do profissional a partir do estado ou busca automática no atendimento selecionado.
     */
    protected static function resolveProfessionalId(callable $get): ?int
    {
        $profId = $get('professional_id');
        if (filled($profId)) {
            return (int) $profId;
        }

        $category = $get('bookable_type');
        $bookableId = $get('bookable_id') ? (int) $get('bookable_id') : null;
        $convenioId = $get('convenio_id') ? (int) $get('convenio_id') : null;
        $mod = $get('modality');
        $isOnline = ($mod instanceof AttendanceModality ? $mod->value : (string) $mod) === AttendanceModality::Online->value;
        $unitId = ! $isOnline && $get('clinic_unit_id') ? (int) $get('clinic_unit_id') : null;

        if ($category && $bookableId) {
            $query = Professional::query()
                ->where('is_active', true)
                ->when($isOnline, fn ($q) => $q->forModality('online'))
                ->when($unitId, fn ($q) => $q->forClinicUnit($unitId));

            if ($convenioId) {
                $query->whereIn('attendance_mode', ['both', 'convenio'])
                    ->whereHas('convenios', fn ($cq) => $cq->where('convenios.id', $convenioId));
            } else {
                $query->where(function ($q): void {
                    $q->whereNull('attendance_mode')
                        ->orWhereIn('attendance_mode', ['both', 'particular']);
                });
            }

            $matched = $query->where(function ($q) use ($category, $bookableId): void {
                $q->where(function ($sub) use ($category, $bookableId): void {
                    $sub->where('category', $category)
                        ->where('bookable_id', $bookableId);
                })->orWhereHas('bookables', function ($sub) use ($category, $bookableId): void {
                    $sub->where('bookable_type', $category)
                        ->where('bookable_id', $bookableId);
                });
            })
                ->first();

            return $matched?->id;
        }

        return null;
    }
}
