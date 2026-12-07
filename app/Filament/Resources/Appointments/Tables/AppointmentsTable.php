<?php

declare(strict_types=1);

namespace App\Filament\Resources\Appointments\Tables;

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceModality;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Models\Appointment;
use App\Models\CashAccount;
use App\Models\ClinicUnit;
use App\Models\Convenio;
use App\Models\PaymentMethod;
use App\Models\Receivable;
use App\Services\Finance\DepositService;
use App\Services\Finance\ReceivableService;
use App\Support\Money;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AppointmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at', 'desc')
            ->columns([
                TextColumn::make('patient_name')
                    ->label('Paciente')
                    ->description(fn ($record): string => (string) $record->patient_phone)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('verification_code')
                    ->label('Cód. Registro')
                    ->badge()
                    ->color('gray')
                    ->fontFamily(FontFamily::Mono)
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Código copiado!')
                    ->sortable(),

                TextColumn::make('bookable_type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ((string) $state) {
                        'consultation' => 'Consulta',
                        'exam' => 'Exame',
                        'combo' => 'Combo',
                        'therapy' => 'Terapia',
                        'dentistry' => 'Odontologia',
                        default => (string) $state,
                    })
                    ->colors([
                        'primary' => 'consultation',
                        'info' => 'exam',
                        'success' => 'combo',
                        'warning' => 'therapy',
                        'danger' => 'dentistry',
                    ]),

                TextColumn::make('bookable_title')
                    ->label('Especialidade')
                    ->searchable(false)
                    ->sortable(false),

                TextColumn::make('modality')
                    ->label('Canal')
                    ->badge()
                    ->sortable(),

                TextColumn::make('convenio.name')
                    ->label('Modalidade')
                    ->badge()
                    ->default('Particular')
                    ->color(fn ($state): string => $state === 'Particular' ? 'gray' : 'info')
                    ->sortable(),

                TextColumn::make('clinic_unit_name')
                    ->label('Unidade')
                    ->badge()
                    ->color('primary')
                    ->placeholder('—')
                    ->visible(fn (): bool => ClinicUnit::hasRegisteredUnits())
                    ->sortable(),

                TextColumn::make('professional.teamMember.name')
                    ->label('Profissional / Médico')
                    ->state(fn (Appointment $record): string => $record->professional?->teamMember->name ?? ($record->professional_name ?: '—'))
                    ->description(fn (Appointment $record): ?string => $record->professional?->hide_professional_online ? '🚫 Oculto no agendamento online' : null)
                    ->searchable(['professional_name'])
                    ->sortable(),

                TextColumn::make('starts_at')
                    ->label('Data / Início')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('ends_at')
                    ->label('Término')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->label('Pagamento')
                    ->badge()
                    ->visible(function (): bool {
                        $user = auth()->user();

                        return $user !== null
                            && $user->canAccessFinance()
                            && ($user->isSuperAdmin() || $user->hasPermission('finance.view') || $user->hasPermission('receivables.view'));
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Solicitado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('clinic_unit_id')
                    ->label('Unidade')
                    ->options(function (): array {
                        if (ClinicUnit::hasRegisteredUnits()) {
                            ClinicUnit::syncHeadquarters();
                        }

                        return ClinicUnit::query()->orderByDesc('is_headquarters')->orderBy('order')->orderBy('name')->pluck('name', 'id')->all();
                    })
                    ->visible(fn (): bool => ClinicUnit::hasRegisteredUnits())
                    ->columnSpan(1),

                SelectFilter::make('convenio_id')
                    ->label('Modalidade / Convênio')
                    ->options(fn (): array => Convenio::query()->where('is_active', true)->orderBy('name')->pluck('name', 'id')->all())
                    ->columnSpan(fn (): int => ClinicUnit::hasRegisteredUnits() ? 1 : 2),

                SelectFilter::make('bookable_type')
                    ->label('Tipo de Atendimento')
                    ->options([
                        'consultation' => 'Consulta',
                        'exam' => 'Exame',
                        'combo' => 'Combo',
                        'therapy' => 'Terapia',
                        'dentistry' => 'Odontologia',
                    ])
                    ->columnSpan(1),

                Filter::make('periodo')
                    ->label('Período')
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'sm' => 3])
                    ->schema([
                        Select::make('atalho')
                            ->label('Período')
                            ->options([
                                '7_dias' => '7 dias',
                                '14_dias' => '14 dias',
                                '1_mes' => '1 mês',
                                '3_meses' => '3 meses',
                            ])
                            ->default('7_dias')
                            ->selectablePlaceholder(false)
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set): void {
                                match ($state) {
                                    '7_dias' => [
                                        $set('data_inicio', Carbon::today()->format('Y-m-d')),
                                        $set('data_fim', Carbon::today()->addDays(7)->format('Y-m-d')),
                                    ],
                                    '14_dias' => [
                                        $set('data_inicio', Carbon::today()->format('Y-m-d')),
                                        $set('data_fim', Carbon::today()->addDays(14)->format('Y-m-d')),
                                    ],
                                    '1_mes' => [
                                        $set('data_inicio', Carbon::today()->format('Y-m-d')),
                                        $set('data_fim', Carbon::today()->addMonth()->format('Y-m-d')),
                                    ],
                                    '3_meses' => [
                                        $set('data_inicio', Carbon::today()->format('Y-m-d')),
                                        $set('data_fim', Carbon::today()->addMonths(3)->format('Y-m-d')),
                                    ],
                                    default => null,
                                };
                            }),

                        DatePicker::make('data_inicio')
                            ->label('Data de Início')
                            ->displayFormat('d/m/Y')
                            ->placeholder('dd/mm/aaaa')
                            ->default(Carbon::today()->format('Y-m-d'))
                            ->live(),

                        DatePicker::make('data_fim')
                            ->label('Data de Fim')
                            ->displayFormat('d/m/Y')
                            ->placeholder('dd/mm/aaaa')
                            ->default(Carbon::today()->addDays(7)->format('Y-m-d'))
                            ->live(),
                    ])
                    ->resetState([
                        'atalho' => '7_dias',
                        'data_inicio' => Carbon::today()->format('Y-m-d'),
                        'data_fim' => Carbon::today()->addDays(7)->format('Y-m-d'),
                    ])
                    ->indicateUsing(function (array $data): ?string {
                        if (! empty($data['atalho'])) {
                            return match ($data['atalho']) {
                                '7_dias' => '7 dias',
                                '14_dias' => '14 dias',
                                '1_mes' => '1 mês',
                                '3_meses' => '3 meses',
                                default => 'Período ativo',
                            };
                        }

                        if (! empty($data['data_inicio']) || ! empty($data['data_fim'])) {
                            return 'Período personalizado';
                        }

                        return null;
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        if (($data['atalho'] ?? null) === 'todos') {
                            return $query;
                        }

                        $inicio = $data['data_inicio'] ?? null;
                        $fim = $data['data_fim'] ?? null;

                        if (empty($inicio) && empty($fim) && ! empty($data['atalho'])) {
                            match ($data['atalho']) {
                                '7_dias' => [
                                    $inicio = Carbon::today()->format('Y-m-d'),
                                    $fim = Carbon::today()->addDays(7)->format('Y-m-d'),
                                ],
                                '14_dias' => [
                                    $inicio = Carbon::today()->format('Y-m-d'),
                                    $fim = Carbon::today()->addDays(14)->format('Y-m-d'),
                                ],
                                '1_mes' => [
                                    $inicio = Carbon::today()->format('Y-m-d'),
                                    $fim = Carbon::today()->addMonth()->format('Y-m-d'),
                                ],
                                '3_meses' => [
                                    $inicio = Carbon::today()->format('Y-m-d'),
                                    $fim = Carbon::today()->addMonths(3)->format('Y-m-d'),
                                ],
                                default => null,
                            };
                        }

                        return $query
                            ->when(
                                $inicio,
                                fn (Builder $q, $date) => $q->whereDate('starts_at', '>=', $date),
                            )
                            ->when(
                                $fim,
                                fn (Builder $q, $date) => $q->whereDate('starts_at', '<=', $date),
                            );
                    }),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options(AppointmentStatus::class)
                    ->columnSpan(1),

                SelectFilter::make('modality')
                    ->label('Canal de Atendimento')
                    ->options(AttendanceModality::class)
                    ->columnSpan(1),

                TernaryFilter::make('hide_professional_online')
                    ->label('Visibilidade do Médico no Site')
                    ->placeholder('Todos os agendamentos')
                    ->trueLabel('Apenas de médicos ocultos no site')
                    ->falseLabel('Apenas de médicos visíveis no site')
                    ->queries(
                        true: fn (Builder $query) => $query->whereHas('professional', fn ($q) => $q->where('hide_professional_online', true)),
                        false: fn (Builder $query) => $query->whereHas('professional', fn ($q) => $q->where('hide_professional_online', false)),
                    )
                    ->columnSpan(2),
            ], layout: FiltersLayout::Dropdown)
            ->filtersFormColumns(3)
            ->filtersFormWidth(Width::FourExtraLarge)
            ->hiddenFilterIndicators()
            ->deferFilters(false)
            ->recordActions([
                Action::make('confirm_deposit')
                    ->label('Confirmar Sinal')
                    ->icon(Heroicon::OutlinedBanknotes)
                    ->color('success')
                    ->visible(fn (Appointment $record): bool => $record->status === AppointmentStatus::AwaitingDeposit && $record->deposit_status === 'pending')
                    ->modalHeading('Confirmar Pagamento de Sinal')
                    ->modalDescription(fn (Appointment $record): string => sprintf(
                        'Confirmar recebimento do sinal de %s para %s?',
                        $record->deposit_amount_cents ? $record->deposit_amount_cents->format() : 'R$ 0,00',
                        $record->patient_name
                    ))
                    ->schema([
                        Select::make('payment_method_id')
                            ->label('Forma de Pagamento')
                            ->options(fn (): array => PaymentMethod::where('is_active', true)->pluck('name', 'id')->all())
                            ->default(fn () => PaymentMethod::where('type', PaymentMethodType::Pix)->value('id'))
                            ->required(),
                        Select::make('cash_account_id')
                            ->label('Conta Caixa / Bancária')
                            ->options(fn (Appointment $record): array => CashAccount::where('is_active', true)->where('clinic_unit_id', $record->clinic_unit_id)->pluck('name', 'id')->all())
                            ->default(fn (Appointment $record) => CashAccount::where('is_active', true)->where('clinic_unit_id', $record->clinic_unit_id)->value('id'))
                            ->required(),
                    ])
                    ->action(function (Appointment $record, array $data): void {
                        $method = PaymentMethod::findOrFail((int) $data['payment_method_id']);
                        $account = CashAccount::findOrFail((int) $data['cash_account_id']);
                        app(DepositService::class)->confirmDeposit($record, $account, $method);

                        Notification::make()
                            ->title('Sinal confirmado com sucesso!')
                            ->body('O agendamento foi liberado na agenda e a transação registrada no livro-caixa.')
                            ->success()
                            ->send();
                    }),

                Action::make('receive_counter')
                    ->label('Receber no Balcão')
                    ->icon(Heroicon::OutlinedCreditCard)
                    ->color('primary')
                    ->visible(fn (Appointment $record): bool => $record->payment_status !== PaymentStatus::Paid
                        && ! in_array($record->status, [AppointmentStatus::Cancelled, AppointmentStatus::NoShow, AppointmentStatus::AwaitingDeposit], true)
                        && (auth()->user()?->hasPermission('receivables.receive') || auth()->user()?->isSuperAdmin() || auth()->user()?->hasPermission('cash_register.operate'))
                    )
                    ->modalHeading('Recebimento no Balcão')
                    ->modalDescription(fn (Appointment $record): string => sprintf(
                        'Paciente: %s | Procedimento: %s | Valor Total: %s',
                        $record->patient_name,
                        $record->bookable_title,
                        $record->final_price_cents->format()
                    ))
                    ->schema([
                        TextInput::make('amount')
                            ->label('Valor a Receber (R$)')
                            ->prefix('R$')
                            ->default(function (Appointment $record): string {
                                $receivable = Receivable::where('appointment_id', $record->id)->first();
                                $balance = $receivable ? $receivable->balance_cents->toDecimal() : $record->final_price_cents->toDecimal();

                                return number_format((float) $balance, 2, ',', '.');
                            })
                            ->required(),
                        Select::make('payment_method_id')
                            ->label('Forma de Pagamento')
                            ->options(fn (): array => PaymentMethod::where('is_active', true)->pluck('name', 'id')->all())
                            ->default(fn () => PaymentMethod::where('type', PaymentMethodType::Cash)->value('id') ?? PaymentMethod::first()?->id)
                            ->required(),
                        Select::make('cash_account_id')
                            ->label('Conta de Destino / Caixa')
                            ->options(fn (Appointment $record): array => CashAccount::where('is_active', true)->where('clinic_unit_id', $record->clinic_unit_id)->pluck('name', 'id')->all())
                            ->default(fn (Appointment $record) => CashAccount::where('is_active', true)->where('clinic_unit_id', $record->clinic_unit_id)->value('id'))
                            ->required(),
                        Textarea::make('notes')
                            ->label('Observações')
                            ->placeholder('Opcional'),
                    ])
                    ->action(function (Appointment $record, array $data): void {
                        $method = PaymentMethod::findOrFail((int) $data['payment_method_id']);
                        $account = CashAccount::findOrFail((int) $data['cash_account_id']);
                        $amount = Money::parse((string) $data['amount']);
                        $notes = isset($data['notes']) ? (string) $data['notes'] : null;
                        $user = auth()->user();

                        try {
                            $receivableService = app(ReceivableService::class);
                            $receivable = $receivableService->createFromAppointment($record);
                            if (! $receivable) {
                                throw new \DomainException('Não foi possível gerar título financeiro para este agendamento.');
                            }

                            $payment = $receivableService->receive(
                                receivable: $receivable,
                                amount: $amount,
                                account: $account,
                                method: $method,
                                paymentDate: today(),
                                notes: $notes,
                                user: $user
                            );

                            Notification::make()
                                ->title('Recebimento registrado com sucesso!')
                                ->body(sprintf('Recebido %s via %s.', $payment->amount_cents->format(), $method->name))
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Erro ao receber')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Action::make('send_confirmation_whatsapp')
                    ->label('Solicitar Confirmação')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->color('warning')
                    ->visible(fn (Appointment $record): bool => $record->status === AppointmentStatus::Pending)
                    ->url(function (Appointment $record): string {
                        $token = $record->ensureConfirmationToken();
                        $confirmUrl = route('agendamento.confirmar', ['token' => $token]);

                        $phone = preg_replace('/\D+/', '', (string) $record->patient_phone);
                        if (strlen($phone) >= 10 && ! str_starts_with($phone, '55')) {
                            $phone = '55'.$phone;
                        }

                        $date = $record->starts_at->format('d/m/Y');
                        $time = $record->starts_at->format('H:i');
                        $service = $record->bookable_title ?: 'Atendimento';
                        $channel = $record->isOnline() ? 'Consulta Online (Telemedicina)' : ($record->clinic_unit_name ?: 'Presencial');

                        $msg = "Olá {$record->patient_name}! Recebemos seu pré-agendamento para *{$service}* ({$channel}) no dia *{$date}* às *{$time}*.\n\n"
                            ."Para garantir seu horário, por favor confirme seu agendamento até *24h antes do atendimento* pelo link seguro abaixo:\n"
                            ."{$confirmUrl}";

                        return 'https://wa.me/'.$phone.'?text='.urlencode($msg);
                    }, shouldOpenInNewTab: true),

                Action::make('send_telemedicine_link')
                    ->label('Enviar Link')
                    ->icon(Heroicon::OutlinedVideoCamera)
                    ->color('primary')
                    ->visible(fn (Appointment $record): bool => $record->isOnline() && $record->status === AppointmentStatus::Confirmed && filled($record->meeting_url))
                    ->url(function (Appointment $record): string {
                        $phone = preg_replace('/\D+/', '', (string) $record->patient_phone);
                        if (strlen($phone) >= 10 && ! str_starts_with($phone, '55')) {
                            $phone = '55'.$phone;
                        }
                        $date = $record->starts_at->format('d/m/Y \à\s H:i');
                        $msg = "Olá {$record->patient_name}! Segue o link da sua Consulta Online agendada para {$date}: {$record->meeting_url}";

                        return 'https://wa.me/'.$phone.'?text='.urlencode($msg);
                    }, shouldOpenInNewTab: true),

                Action::make('confirm')
                    ->label('Confirmar')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (Appointment $record): bool => $record->status === AppointmentStatus::Pending)
                    ->requiresConfirmation()
                    ->modalHeading('Confirmar Agendamento')
                    ->modalDescription('Deseja marcar este pré-agendamento como confirmado pela recepção?')
                    ->action(function (Appointment $record): void {
                        $record->update(['status' => AppointmentStatus::Confirmed]);
                        Notification::make()
                            ->title('Agendamento confirmado!')
                            ->success()
                            ->send();
                    }),
                Action::make('viewConfirmation')
                    ->label('Visualizar')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('info')
                    ->tooltip('Visualizar página de confirmação')
                    ->url(function (Appointment $record): string {
                        if (empty($record->verification_code)) {
                            $code = Appointment::generateVerificationCode($record->clinic_unit_id, $record->starts_at);
                            $record->updateQuietly(['verification_code' => $code]);
                        }

                        return route('agendamento.confirmado', ['code' => $record->verification_code]);
                    })
                    ->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
