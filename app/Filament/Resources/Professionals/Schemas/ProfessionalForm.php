<?php

declare(strict_types=1);

namespace App\Filament\Resources\Professionals\Schemas;

use App\Enums\TelemedicineMode;
use App\Models\ClinicUnit;
use App\Models\Professional;
use App\Models\TeamMember;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;

class ProfessionalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('ProfessionalTabs')
                    ->tabs([
                        Tab::make('Profissional & Atendimento')
                            ->icon(Heroicon::OutlinedUser)
                            ->schema([
                                Grid::make(2)->schema([
                                    Select::make('category')
                                        ->label('Tipo de Atendimento')
                                        ->placeholder('Selecione o tipo de atendimento...')
                                        ->options([
                                            'consultation' => 'Consulta',
                                            'exam' => 'Exames',
                                            'combo' => 'Combo',
                                            'therapy' => 'Terapia',
                                            'dentistry' => 'Odontologia',
                                        ])
                                        ->live()
                                        ->required()
                                        ->afterStateUpdated(fn (callable $set) => $set('bookable_id', null)),

                                    Select::make('bookable_id')
                                        ->label('Especialidade')
                                        ->placeholder(fn (callable $get) => blank($get('category')) ? 'Selecione o tipo primeiro...' : 'Selecione a especialidade...')
                                        ->options(fn (callable $get) => Professional::getActiveBookablesForCategory($get('category')))
                                        ->searchable()
                                        ->preload()
                                        ->disabled(fn (callable $get) => blank($get('category')))
                                        ->required(),
                                ]),

                                Placeholder::make('multi_unit_notice')
                                    ->hiddenLabel()
                                    ->visible(fn (callable $get): bool => count((array) ($get('clinicUnits') ?? [])) > 1)
                                    ->content(fn (): HtmlString => new HtmlString('
                                        <div style="border-radius: 0.75rem; border: 1px solid rgba(245, 158, 11, 0.45); background: rgba(245, 158, 11, 0.1); padding: 1rem 1.25rem; display: flex; align-items: flex-start; gap: 0.75rem;">
                                            <div style="flex-shrink: 0; color: #f59e0b; margin-top: 0.125rem;">
                                                <svg style="width: 1.35rem; height: 1.35rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 style="font-size: 0.9rem; font-weight: 600; color: #d97706; margin: 0 0 0.25rem 0;">Atendimento em Múltiplas Unidades</h4>
                                                <p style="font-size: 0.825rem; line-height: 1.45; color: #b45309; margin: 0;">Esse atendimento estará disponível em unidades diferentes, então não se pode vincular um profissional.</p>
                                            </div>
                                        </div>
                                    '))
                                    ->columnSpanFull(),

                                Select::make('team_member_id')
                                    ->label('Médico / Profissional')
                                    ->placeholder(fn (callable $get): string => count((array) ($get('clinicUnits') ?? [])) > 1
                                        ? 'Indisponível (múltiplas unidades selecionadas)'
                                        : 'Selecione o profissional cadastrado (opcional)...')
                                    ->options(
                                        fn () => TeamMember::query()
                                            ->where('is_active', true)
                                            ->orderBy('name')
                                            ->get()
                                            ->mapWithKeys(fn (TeamMember $m): array => [
                                                $m->id => $m->role_title ? "{$m->name} ({$m->role_title})" : $m->name,
                                            ])
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->nullable()
                                    ->disabled(fn (callable $get): bool => count((array) ($get('clinicUnits') ?? [])) > 1)
                                    ->rules([
                                        function (callable $get): \Closure {
                                            return function (string $attribute, $value, \Closure $fail) use ($get): void {
                                                $units = (array) ($get('clinicUnits') ?? []);
                                                if (count($units) > 1 && filled($value)) {
                                                    $fail('Esse atendimento estará disponível em unidades diferentes, então não se pode vincular um profissional.');
                                                }
                                            };
                                        },
                                    ])
                                    ->helperText(function (callable $get): string {
                                        if (count((array) ($get('clinicUnits') ?? [])) > 1) {
                                            return 'Esse atendimento estará disponível em unidades diferentes, então não se pode vincular um profissional.';
                                        }

                                        return 'Opcional. Deixe em branco para cadastrar a disponibilidade do atendimento sem vincular a um profissional específico.';
                                    }),

                                Toggle::make('hide_professional_online')
                                    ->label('Ocultar Médico / Profissional no Agendamento Online')
                                    ->helperText('Quando ativado, o profissional é ocultado da escolha do paciente no Passo 2 do Agendamento Online no site, mas continua 100% ativo e disponível para agendamentos manuais pela recepção no Painel Administrativo.')
                                    ->default(false)
                                    ->columnSpanFull(),

                                Radio::make('attendance_mode')
                                    ->label('Modalidade do Atendimento')
                                    ->options([
                                        'both' => 'Ambos (Particular e Convênio)',
                                        'particular' => 'Somente Particular',
                                        'convenio' => 'Somente Convênio',
                                    ])
                                    ->default('both')
                                    ->live()
                                    ->required()
                                    ->helperText('Define se esta disponibilidade estará liberada para agendamentos particulares, convênio ou ambos.')
                                    ->columnSpanFull(),

                                Select::make('convenios')
                                    ->label('Convênios Atendidos nesta Disponibilidade')
                                    ->relationship('convenios', 'name', fn ($query) => $query->where('is_active', true)->orderBy('order'))
                                    ->multiple()
                                    ->preload()
                                    ->searchable()
                                    ->visible(fn (callable $get): bool => in_array($get('attendance_mode'), ['both', 'convenio'], true))
                                    ->required(fn (callable $get): bool => in_array($get('attendance_mode'), ['both', 'convenio'], true))
                                    ->helperText('Selecione quais convênios ativos o profissional aceita nesta disponibilidade.')
                                    ->columnSpanFull(),

                                Select::make('clinicUnits')
                                    ->label('Unidades de Atendimento')
                                    ->relationship('clinicUnits', 'name', function ($query) {
                                        ClinicUnit::syncHeadquarters();

                                        return $query->where('is_active', true)->orderByDesc('is_headquarters')->orderBy('order')->orderBy('name');
                                    })
                                    ->multiple()
                                    ->preload()
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set): void {
                                        if (is_array($state) && count($state) > 1) {
                                            $set('team_member_id', null);
                                        }
                                    })
                                    ->visible(fn (): bool => ClinicUnit::hasRegisteredUnits())
                                    ->helperText(function (callable $get): string {
                                        $units = (array) ($get('clinicUnits') ?? []);
                                        if (count($units) > 1) {
                                            return 'Atenção: Ao selecionar mais de uma unidade, esse atendimento estará disponível em unidades diferentes, então não se pode vincular um profissional.';
                                        }

                                        return 'Selecione em quais unidades (Unidade Matriz e/ou filiais) esta disponibilidade é atendida. Se deixar em branco, estará disponível em todas as unidades ativas.';
                                    })
                                    ->columnSpanFull(),

                                Grid::make(2)->schema([
                                    Select::make('telemedicine_mode')
                                        ->label('Canal de Atendimento (Presencial / Online)')
                                        ->options(TelemedicineMode::class)
                                        ->default(TelemedicineMode::InPersonOnly->value)
                                        ->live()
                                        ->required()
                                        ->helperText('Define se esta agenda aceita apenas atendimento presencial, consulta online (telemedicina) ou ambos.'),

                                    TextInput::make('telemedicine_room_url')
                                        ->label('Link Fixo da Sala de Teleconsulta (Opcional)')
                                        ->placeholder('https://meet.google.com/xxx-xxxx-xxx')
                                        ->url()
                                        ->maxLength(500)
                                        ->visible(fn (callable $get): bool => in_array(
                                            $get('telemedicine_mode') instanceof TelemedicineMode
                                                ? $get('telemedicine_mode')->value
                                                : (string) $get('telemedicine_mode'),
                                            [TelemedicineMode::OnlineOnly->value, TelemedicineMode::Both->value],
                                            true
                                        ))
                                        ->helperText('Opcional. Se informado, será associado automaticamente aos novos agendamentos online deste profissional.'),
                                ]),
                            ]),

                        Tab::make('Formato & Regras do Atendimento')
                            ->icon(Heroicon::OutlinedClock)
                            ->schema([
                                Grid::make(2)->schema([
                                    DatePicker::make('start_date')
                                        ->label('Data Inicial')
                                        ->placeholder('Selecione a data inicial...')
                                        ->prefixIcon(Heroicon::OutlinedCalendar)
                                        ->helperText('Disponível a partir de hoje em diante (atendimento padrão de segunda a sexta-feira).')
                                        ->native(false)
                                        ->displayFormat('d/m/Y')
                                        ->weekStartsOnSunday()
                                        ->closeOnDateSelection()
                                        ->minDate(fn (string $operation, ?Professional $record) => $operation === 'edit' && $record?->start_date && $record->start_date->lt(now()->startOfDay()) ? $record->start_date : now()->startOfDay())
                                        ->live()
                                        ->afterStateUpdated(function (callable $get, callable $set): void {
                                            $startDate = $get('start_date');
                                            $endDate = $get('end_date');
                                            if (filled($startDate) && filled($endDate) && Carbon::parse($endDate)->lt(Carbon::parse($startDate))) {
                                                $set('end_date', $startDate);
                                            }
                                        })
                                        ->required(),

                                    DatePicker::make('end_date')
                                        ->label('Data Final')
                                        ->placeholder('Selecione a data final...')
                                        ->prefixIcon(Heroicon::OutlinedCalendar)
                                        ->helperText('Atendimento padrão de segunda a sexta. Para sábados e domingos, cadastre em Exceções & Bloqueios.')
                                        ->native(false)
                                        ->displayFormat('d/m/Y')
                                        ->weekStartsOnSunday()
                                        ->closeOnDateSelection()
                                        ->minDate(fn (callable $get) => filled($get('start_date')) ? Carbon::parse($get('start_date'))->startOfDay() : now()->startOfDay())
                                        ->required(),
                                ]),

                                Grid::make(2)->schema([
                                    TimePicker::make('start_time')
                                        ->label('Hora Inicial')
                                        ->seconds(false)
                                        ->live()
                                        ->required()
                                        ->rules([
                                            function (callable $get, ?Professional $record): \Closure {
                                                return function (string $attribute, $value, \Closure $fail) use ($get, $record): void {
                                                    $teamMemberId = $get('team_member_id');
                                                    $startDate = $get('start_date');
                                                    $endDate = $get('end_date');
                                                    $startTime = $value;
                                                    $endTime = $get('end_time');

                                                    if ($teamMemberId && $startDate && $endDate && $startTime && $endTime) {
                                                        $startFormatted = is_string($startTime) ? substr($startTime, 0, 5) : Carbon::parse($startTime)->format('H:i');
                                                        $endFormatted = is_string($endTime) ? substr($endTime, 0, 5) : Carbon::parse($endTime)->format('H:i');

                                                        $conflict = Professional::query()
                                                            ->where('team_member_id', $teamMemberId)
                                                            ->where('is_active', true)
                                                            ->when($record?->id, fn ($q) => $q->where('id', '!=', $record->id))
                                                            ->where(function ($sub) use ($startDate, $endDate): void {
                                                                $sub->where(function ($dq) use ($endDate): void {
                                                                    $dq->whereNull('start_date')->orWhere('start_date', '<=', $endDate);
                                                                })->where(function ($dq) use ($startDate): void {
                                                                    $dq->whereNull('end_date')->orWhere('end_date', '>=', $startDate);
                                                                });
                                                            })
                                                            ->where(function ($q) use ($startFormatted, $endFormatted): void {
                                                                $q->where('start_time', '<', $endFormatted.':00')
                                                                    ->where('end_time', '>', $startFormatted.':00');
                                                            })
                                                            ->first();

                                                        if ($conflict) {
                                                            $period = ($conflict->start_date && $conflict->end_date)
                                                                ? "no período de {$conflict->start_date->format('d/m/Y')} a {$conflict->end_date->format('d/m/Y')}"
                                                                : '';
                                                            $hours = 'das '.substr((string) $conflict->start_time, 0, 5).' às '.substr((string) $conflict->end_time, 0, 5);

                                                            $fail("Este médico já possui uma disponibilidade cadastrada {$period} {$hours}. Não é permitido cadastrar horários conflitantes para o mesmo médico.");
                                                        }
                                                    }
                                                };
                                            },
                                        ]),

                                    TimePicker::make('end_time')
                                        ->label('Hora Final')
                                        ->seconds(false)
                                        ->live()
                                        ->required(),
                                ]),

                                Radio::make('attendance_type')
                                    ->label('Tipo de Atendimento')
                                    ->options([
                                        'duration' => 'Por Duração',
                                        'continuous' => 'Contínuo',
                                    ])
                                    ->default('duration')
                                    ->live()
                                    ->required(),

                                TextInput::make('slot_minutes')
                                    ->label('Duração do Agendamento (minutos)')
                                    ->helperText('Tempo em minutos de cada atendimento (ex: 15, 20, 30, 45, 60 min).')
                                    ->numeric()
                                    ->default(30)
                                    ->minValue(5)
                                    ->visible(fn (callable $get) => ($get('attendance_type') ?? 'duration') === 'duration')
                                    ->required(fn (callable $get) => ($get('attendance_type') ?? 'duration') === 'duration'),

                                TextInput::make('continuous_slots')
                                    ->label('Quantidade de Agendamentos')
                                    ->helperText(function (callable $get): string {
                                        $startTime = $get('start_time');
                                        $endTime = $get('end_time');
                                        if ($startTime && $endTime) {
                                            $start = Carbon::parse($startTime);
                                            $end = Carbon::parse($endTime);
                                            if ($end->gt($start)) {
                                                $total = abs((int) $start->diffInMinutes($end));
                                                $slots = (int) $get('continuous_slots');
                                                if ($slots > 0) {
                                                    $perSlot = (int) floor($total / $slots);
                                                    $buffer = (int) $get('buffer_minutes');
                                                    if ($buffer > 0) {
                                                        $effective = max(0, $perSlot - $buffer);

                                                        return "Total diário: {$total} min dividido em {$slots} agendamentos ({$perSlot} min por intervalo: {$effective} min atendimento + {$buffer} min limpeza/descanso).";
                                                    }

                                                    return "Total diário: {$total} min dividido em {$slots} agendamentos ({$perSlot} min por atendimento).";
                                                }

                                                return "Total de atendimento diário: {$total} min.";
                                            }
                                        }

                                        return 'Quantidade total de agendamentos distribuídos neste intervalo.';
                                    })
                                    ->numeric()
                                    ->default(10)
                                    ->minValue(1)
                                    ->live()
                                    ->visible(fn (callable $get) => $get('attendance_type') === 'continuous')
                                    ->required(fn (callable $get) => $get('attendance_type') === 'continuous')
                                    ->rules([
                                        function (callable $get): \Closure {
                                            return function (string $attribute, $value, \Closure $fail) use ($get): void {
                                                if (($get('attendance_type') ?? 'duration') === 'continuous') {
                                                    $startTime = $get('start_time');
                                                    $endTime = $get('end_time');
                                                    $buffer = (int) $get('buffer_minutes');

                                                    if ($startTime && $endTime && (int) $value > 0) {
                                                        $start = Carbon::parse($startTime);
                                                        $end = Carbon::parse($endTime);
                                                        if ($end->gt($start)) {
                                                            $totalMinutes = abs((int) $start->diffInMinutes($end));
                                                            $divisionMinutes = (int) floor($totalMinutes / (int) $value);

                                                            if ($buffer >= $divisionMinutes) {
                                                                $fail("Com {$value} agendamentos, o tempo de cada divisão ({$divisionMinutes} min) não comporta o Intervalo de Limpeza/Descanso atual ({$buffer} min). Reduza o descanso ou a quantidade de agendamentos.");
                                                            }
                                                        }
                                                    }
                                                }
                                            };
                                        },
                                    ]),

                                Grid::make(2)->schema([
                                    TextInput::make('min_notice_hours')
                                        ->label('Antecedência Mínima para Reserva (horas)')
                                        ->helperText('Tempo mínimo antes do horário para poder reservar online.')
                                        ->required()
                                        ->numeric()
                                        ->default(2)
                                        ->minValue(0),

                                    TextInput::make('buffer_minutes')
                                        ->label('Intervalo de Limpeza / Descanso (minutos)')
                                        ->helperText(function (callable $get): string {
                                            $type = $get('attendance_type') ?? 'duration';
                                            if ($type === 'continuous') {
                                                $startTime = $get('start_time');
                                                $endTime = $get('end_time');
                                                $slots = (int) $get('continuous_slots');

                                                if ($startTime && $endTime && $slots > 0) {
                                                    $start = Carbon::parse($startTime);
                                                    $end = Carbon::parse($endTime);
                                                    if ($end->gt($start)) {
                                                        $total = abs((int) $start->diffInMinutes($end));
                                                        $division = (int) floor($total / $slots);

                                                        return "Cada intervalo terá {$division} min. O Intervalo de Limpeza/Descanso deve ser menor que {$division} min.";
                                                    }
                                                }
                                            }

                                            return 'Tempo de espera/higienização obrigatório entre atendimentos.';
                                        })
                                        ->required()
                                        ->numeric()
                                        ->default(0)
                                        ->minValue(0)
                                        ->live()
                                        ->rules([
                                            function (callable $get): \Closure {
                                                return function (string $attribute, $value, \Closure $fail) use ($get): void {
                                                    $type = $get('attendance_type') ?? 'duration';

                                                    if ($type === 'continuous') {
                                                        $startTime = $get('start_time');
                                                        $endTime = $get('end_time');
                                                        $slots = (int) $get('continuous_slots');

                                                        if ($startTime && $endTime && $slots > 0) {
                                                            $start = Carbon::parse($startTime);
                                                            $end = Carbon::parse($endTime);

                                                            if ($end->lte($start)) {
                                                                $fail('A Hora Final deve ser posterior à Hora Inicial.');

                                                                return;
                                                            }

                                                            $totalMinutes = abs((int) $start->diffInMinutes($end));
                                                            $divisionMinutes = (int) floor($totalMinutes / $slots);

                                                            if ((int) $value >= $divisionMinutes) {
                                                                $fail("Não se pode adicionar um Intervalo de Limpeza/Descanso ({$value} min) que ultrapasse ou iguale o tempo total de cada atendimento ({$divisionMinutes} min) dividido na Quantidade de Agendamentos.");
                                                            }
                                                        }
                                                    }
                                                };
                                            },
                                        ]),
                                ]),
                            ]),

                        Tab::make('Disponibilidade & Status')
                            ->icon(Heroicon::OutlinedGlobeAlt)
                            ->schema([
                                Grid::make(2)->schema([
                                    Toggle::make('accepts_online')
                                        ->label('Agendamento Online no Site')
                                        ->helperText('Ativa ou desativa a disponibilidade pública deste atendimento para marcações no site.')
                                        ->default(true)
                                        ->required(),

                                    Toggle::make('is_active')
                                        ->label('Ativo na Agenda')
                                        ->helperText('Ativa ou suspende o profissional e o atendimento na agenda.')
                                        ->default(true)
                                        ->required(),
                                ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
