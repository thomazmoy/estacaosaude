<?php

declare(strict_types=1);

namespace App\Filament\Resources\ScheduleExceptions\Schemas;

use App\Enums\AttendanceCategory;
use App\Enums\AttendanceType;
use App\Enums\ScheduleExceptionType;
use App\Models\Professional;
use Carbon\Carbon;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;

class ScheduleExceptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('ScheduleExceptionTabs')
                    ->tabs([
                        Tab::make('Tipo & Profissional')
                            ->icon(Heroicon::OutlinedUser)
                            ->schema([
                                Grid::make(2)->schema([
                                    Select::make('type')
                                        ->label('Tipo de Registro')
                                        ->options(ScheduleExceptionType::class)
                                        ->default(ScheduleExceptionType::Block->value)
                                        ->live()
                                        ->required()
                                        ->afterStateUpdated(function ($state, callable $set, callable $get): void {
                                            if (self::isExtra($state)) {
                                                $profId = $get('professional_id');
                                                if ($profId) {
                                                    $prof = Professional::find($profId);
                                                    if ($prof) {
                                                        self::fillFromProfessional($prof, $set, $get);
                                                    }
                                                }
                                            }
                                        })
                                        ->helperText('Selecione "Bloqueio / Ausência" para suspender horários (médico ausente, folga, feriado, clínica fechada) ou "Horário Extra" para abrir horários especiais de atendimento na agenda online (plantões de sábado, domingo e horários estendidos).'),

                                    Select::make('professional_id')
                                        ->label('Médico / Profissional da Agenda')
                                        ->relationship('professional', 'id', fn ($query) => $query->with(['teamMember', 'clinicUnits']))
                                        ->getOptionLabelFromRecordUsing(function ($record): string {
                                            $name = $record->teamMember?->name;
                                            $hiddenNotice = $record->hide_professional_online ? ' [Oculto no site]' : '';
                                            $profName = $name ? "{$name}{$hiddenNotice}" : "Sem profissional vinculado{$hiddenNotice}";

                                            // Tipo de Atendimento / Categoria / Profissional (se houver) / DataHora / Unidade
                                            $tipoAtendimento = $record->category instanceof AttendanceCategory
                                                ? $record->category->getLabel()
                                                : (AttendanceCategory::tryFrom((string) $record->category)?->getLabel() ?? 'Consulta');

                                            $categoria = $record->bookable_title ?: '—';

                                            $startTime = $record->start_time ? substr((string) $record->start_time, 0, 5) : null;
                                            $endTime = $record->end_time ? substr((string) $record->end_time, 0, 5) : null;
                                            $timeRange = ($startTime && $endTime) ? "{$startTime} às {$endTime}" : ($startTime ? "A partir de {$startTime}" : 'Sem horário fixo');

                                            $dateRange = '';
                                            if ($record->start_date && $record->end_date) {
                                                $dateRange = $record->start_date->format('d/m/Y').' a '.$record->end_date->format('d/m/Y');
                                            } elseif ($record->start_date) {
                                                $dateRange = 'A partir de '.$record->start_date->format('d/m/Y');
                                            } elseif ($record->end_date) {
                                                $dateRange = 'Até '.$record->end_date->format('d/m/Y');
                                            }

                                            $dataHora = $dateRange ? "{$timeRange} ({$dateRange})" : $timeRange;

                                            $units = $record->clinicUnits->pluck('name')->all();
                                            $unidade = ! empty($units) ? implode(', ', $units) : 'Todas as Unidades';

                                            return "{$tipoAtendimento} / {$categoria} / {$profName} / {$dataHora} / {$unidade}";
                                        })
                                        ->searchable()
                                        ->preload()
                                        ->default(null)
                                        ->live()
                                        ->afterStateUpdated(function ($state, callable $set, callable $get): void {
                                            if (! $state) {
                                                return;
                                            }

                                            $prof = Professional::find($state);
                                            if ($prof) {
                                                self::fillFromProfessional($prof, $set, $get);
                                            }
                                        })
                                        ->required(fn (callable $get): bool => self::isExtra($get('type')))
                                        ->helperText(fn (callable $get): string => self::isExtra($get('type'))
                                            ? 'Obrigatório para Horário Extra: selecione a agenda do profissional que atenderá neste período.'
                                            : 'Deixe vazio para aplicar o bloqueio a toda a clínica (ex: feriado, reforma) ou selecione um cadastro específico.'
                                        ),
                                ]),
                            ]),

                        Tab::make('Data & Horário')
                            ->icon(Heroicon::OutlinedCalendar)
                            ->schema([
                                Grid::make(2)->schema([
                                    DateTimePicker::make('starts_at')
                                        ->label('Data e Horário de Início')
                                        ->displayFormat('d/m/Y H:i')
                                        ->seconds(false)
                                        ->closeOnDateSelection()
                                        ->live()
                                        ->required(),

                                    DateTimePicker::make('ends_at')
                                        ->label('Data e Horário de Término')
                                        ->displayFormat('d/m/Y H:i')
                                        ->seconds(false)
                                        ->closeOnDateSelection()
                                        ->live()
                                        ->after('starts_at')
                                        ->required(),
                                ]),
                            ]),

                        Tab::make('Formato & Regras do Atendimento')
                            ->icon(Heroicon::OutlinedClock)
                            ->schema([
                                Placeholder::make('block_notice')
                                    ->hiddenLabel()
                                    ->visible(fn (callable $get): bool => ! self::isExtra($get('type')))
                                    ->content(fn (): HtmlString => new HtmlString('
                                        <div style="border-radius: 0.75rem; border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.08); padding: 1.25rem 1.5rem; display: flex; align-items: flex-start; gap: 1rem;">
                                            <div style="flex-shrink: 0; color: #f59e0b; margin-top: 0.125rem;">
                                                <svg style="width: 1.5rem; height: 1.5rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 style="font-size: 0.95rem; font-weight: 600; color: #d97706; margin: 0 0 0.35rem 0;">Aba exclusiva para Horário Extra</h4>
                                                <p style="font-size: 0.875rem; line-height: 1.5; color: #b45309; margin: 0;">Para registros do tipo <strong>Bloqueio / Ausência</strong>, todos os horários do período selecionado ficarão suspensos automaticamente na agenda online da clínica.<br><br>As configurações de formato (Por Duração / Contínuo), quantidade de vagas e intervalos de descanso aplicam-se exclusivamente quando você seleciona o tipo <strong>Horário Extra</strong> na primeira aba.</p>
                                            </div>
                                        </div>
                                    ')),

                                Radio::make('attendance_type')
                                    ->label('Tipo de Atendimento')
                                    ->options([
                                        'duration' => 'Por Duração',
                                        'continuous' => 'Contínuo',
                                    ])
                                    ->default('duration')
                                    ->live()
                                    ->visible(fn (callable $get): bool => self::isExtra($get('type')))
                                    ->required(fn (callable $get): bool => self::isExtra($get('type'))),

                                TextInput::make('slot_minutes')
                                    ->label('Duração do Agendamento (minutos)')
                                    ->helperText('Tempo em minutos de cada atendimento neste horário extra (ex: 15, 20, 30, 45, 60 min).')
                                    ->numeric()
                                    ->default(30)
                                    ->minValue(5)
                                    ->visible(fn (callable $get): bool => self::isExtra($get('type')) && ($get('attendance_type') ?? 'duration') === 'duration')
                                    ->required(fn (callable $get): bool => self::isExtra($get('type')) && ($get('attendance_type') ?? 'duration') === 'duration'),

                                TextInput::make('continuous_slots')
                                    ->label('Quantidade de Agendamentos')
                                    ->helperText(function (callable $get): string {
                                        $startsAt = $get('starts_at');
                                        $endsAt = $get('ends_at');
                                        if ($startsAt && $endsAt) {
                                            $start = Carbon::parse($startsAt);
                                            $end = Carbon::parse($endsAt);
                                            if ($end->gt($start)) {
                                                $total = abs((int) $start->diffInMinutes($end));
                                                $slots = (int) $get('continuous_slots');
                                                if ($slots > 0) {
                                                    $perSlot = (int) floor($total / $slots);
                                                    $buffer = (int) $get('buffer_minutes');
                                                    if ($buffer > 0) {
                                                        $effective = max(0, $perSlot - $buffer);

                                                        return "Total do horário extra: {$total} min dividido em {$slots} agendamentos ({$perSlot} min por intervalo: {$effective} min atendimento + {$buffer} min limpeza/descanso).";
                                                    }

                                                    return "Total do horário extra: {$total} min dividido em {$slots} agendamentos ({$perSlot} min por atendimento).";
                                                }

                                                return "Total de atendimento neste horário extra: {$total} min.";
                                            }
                                        }

                                        return 'Quantidade total de agendamentos distribuídos neste intervalo de horário extra.';
                                    })
                                    ->numeric()
                                    ->default(10)
                                    ->minValue(1)
                                    ->live()
                                    ->visible(fn (callable $get): bool => self::isExtra($get('type')) && $get('attendance_type') === 'continuous')
                                    ->required(fn (callable $get): bool => self::isExtra($get('type')) && $get('attendance_type') === 'continuous')
                                    ->rules([
                                        function (callable $get): \Closure {
                                            return function (string $attribute, $value, \Closure $fail) use ($get): void {
                                                if (self::isExtra($get('type')) && ($get('attendance_type') ?? 'duration') === 'continuous') {
                                                    $startsAt = $get('starts_at');
                                                    $endsAt = $get('ends_at');
                                                    $buffer = (int) $get('buffer_minutes');

                                                    if ($startsAt && $endsAt && (int) $value > 0) {
                                                        $start = Carbon::parse($startsAt);
                                                        $end = Carbon::parse($endsAt);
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
                                        ->helperText('Tempo mínimo antes do horário extra para poder reservar online.')
                                        ->visible(fn (callable $get): bool => self::isExtra($get('type')))
                                        ->required(fn (callable $get): bool => self::isExtra($get('type')))
                                        ->numeric()
                                        ->default(2)
                                        ->minValue(0),

                                    TextInput::make('buffer_minutes')
                                        ->label('Intervalo de Limpeza / Descanso (minutos)')
                                        ->helperText(function (callable $get): string {
                                            $type = $get('attendance_type') ?? 'duration';
                                            if ($type === 'continuous') {
                                                $startsAt = $get('starts_at');
                                                $endsAt = $get('ends_at');
                                                $slots = (int) $get('continuous_slots');

                                                if ($startsAt && $endsAt && $slots > 0) {
                                                    $start = Carbon::parse($startsAt);
                                                    $end = Carbon::parse($endsAt);
                                                    if ($end->gt($start)) {
                                                        $total = abs((int) $start->diffInMinutes($end));
                                                        $division = (int) floor($total / $slots);

                                                        return "Cada intervalo terá {$division} min. O Intervalo de Limpeza/Descanso deve ser menor que {$division} min.";
                                                    }
                                                }
                                            }

                                            return 'Tempo de espera/higienização obrigatório entre atendimentos no horário extra.';
                                        })
                                        ->visible(fn (callable $get): bool => self::isExtra($get('type')))
                                        ->required(fn (callable $get): bool => self::isExtra($get('type')))
                                        ->numeric()
                                        ->default(0)
                                        ->minValue(0)
                                        ->live()
                                        ->rules([
                                            function (callable $get): \Closure {
                                                return function (string $attribute, $value, \Closure $fail) use ($get): void {
                                                    $type = $get('attendance_type') ?? 'duration';

                                                    if (self::isExtra($get('type')) && $type === 'continuous') {
                                                        $startsAt = $get('starts_at');
                                                        $endsAt = $get('ends_at');
                                                        $slots = (int) $get('continuous_slots');

                                                        if ($startsAt && $endsAt && $slots > 0) {
                                                            $start = Carbon::parse($startsAt);
                                                            $end = Carbon::parse($endsAt);

                                                            if ($end->lte($start)) {
                                                                $fail('A Data e Horário de Término deve ser posterior ao Início.');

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

                        Tab::make('Motivo / Justificativa')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                Textarea::make('reason')
                                    ->label('Motivo / Justificativa')
                                    ->placeholder(fn (callable $get): string => self::isExtra($get('type'))
                                        ? 'Descreva a finalidade deste horário extra (ex: Plantão especial de sábado, Atendimento de retorno, Mutirão de atendimento, Horário especial de fim de ano)...'
                                        : 'Descreva a justificativa deste bloqueio (ex: Feriado nacional, Congresso médico, Folga compensatória, Reforma do consultório)...'
                                    )
                                    ->helperText('Caixa de texto para identificação e auditoria interna da administração da clínica.')
                                    ->rows(4)
                                    ->maxLength(1000)
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    private static function isExtra(mixed $type): bool
    {
        if ($type instanceof ScheduleExceptionType) {
            return $type === ScheduleExceptionType::Extra;
        }

        return $type === 'extra' || $type === ScheduleExceptionType::Extra->value;
    }

    public static function fillFromProfessional(Professional $prof, callable $set, ?callable $get = null): void
    {
        $startDate = $prof->start_date ? $prof->start_date->format('Y-m-d') : now()->format('Y-m-d');
        $startTime = $prof->start_time ? substr((string) $prof->start_time, 0, 5) : '08:00';
        $set('starts_at', "{$startDate} {$startTime}");

        $endDate = $prof->end_date
            ? $prof->end_date->format('Y-m-d')
            : ($prof->start_date ? $prof->start_date->format('Y-m-d') : now()->format('Y-m-d'));
        $endTime = $prof->end_time ? substr((string) $prof->end_time, 0, 5) : '18:00';
        $set('ends_at', "{$endDate} {$endTime}");

        $attendanceType = $prof->attendance_type instanceof AttendanceType
            ? $prof->attendance_type->value
            : ($prof->attendance_type ?: 'duration');

        $set('attendance_type', $attendanceType);
        $set('slot_minutes', $prof->slot_minutes ?? 30);
        $set('continuous_slots', $prof->continuous_slots ?? 10);
        $set('min_notice_hours', $prof->min_notice_hours ?? 2);
        $set('buffer_minutes', $prof->buffer_minutes ?? 0);
    }
}
