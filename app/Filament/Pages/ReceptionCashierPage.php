<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Enums\AppointmentStatus;
use App\Enums\CashAccountType;
use App\Enums\CashMovementType;
use App\Enums\CashRegisterStatus;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Models\Appointment;
use App\Models\CashAccount;
use App\Models\CashRegisterSession;
use App\Models\ClinicUnit;
use App\Models\PaymentMethod;
use App\Models\Receivable;
use App\Services\Finance\CashRegisterService;
use App\Services\Finance\ReceivableService;
use App\Support\Money;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class ReceptionCashierPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedComputerDesktop;

    protected static string|UnitEnum|null $navigationGroup = 'Financeiro';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Frente de Caixa (Balcão)';

    protected static ?string $title = 'Frente de Caixa e Recebimento no Balcão';

    protected string $view = 'filament.pages.reception-cashier-page';

    public string $selectedDate;

    public ?int $selectedUnitId = null;

    public ?int $selectedAppointmentId = null;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && (
            $user->isSuperAdmin()
            || $user->hasPermission('cash_register.operate')
            || $user->hasPermission('receivables.receive')
            || $user->hasPermission('cash_register.view')
        );
    }

    public function mount(): void
    {
        $this->selectedDate = Carbon::today()->toDateString();

        $user = auth()->user();
        if ($user && ! $user->isSuperAdmin() && $user->clinic_unit_id) {
            $this->selectedUnitId = $user->clinic_unit_id;
        } else {
            $this->selectedUnitId = ClinicUnit::where('is_active', true)->value('id');
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('openSession')
                ->label('Abrir Caixa Balcão')
                ->icon(Heroicon::OutlinedLockOpen)
                ->color('success')
                ->visible(function (): bool {
                    $active = $this->getActiveSession();

                    return $active === null && (auth()->user()?->can('create', CashRegisterSession::class) ?? false);
                })
                ->form(function (): array {
                    $unitId = $this->selectedUnitId;
                    $openAccountIds = CashRegisterSession::where('status', CashRegisterStatus::Open)->pluck('cash_account_id');

                    return [
                        Select::make('cash_account_id')
                            ->label('Conta / Gaveta Física')
                            ->options(
                                CashAccount::query()
                                    ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
                                    ->where('type', CashAccountType::CashDrawer)
                                    ->where('is_active', true)
                                    ->whereNotIn('id', $openAccountIds)
                                    ->pluck('name', 'id')
                                    ->all()
                            )
                            ->required()
                            ->helperText('Selecione a gaveta ou caixa físico para esta recepção.'),
                        TextInput::make('opening_balance')
                            ->label('Troco Inicial (R$)')
                            ->prefix('R$')
                            ->default('0,00')
                            ->required(),
                    ];
                })
                ->action(function (array $data): void {
                    $user = auth()->user();
                    $unit = ClinicUnit::findOrFail($this->selectedUnitId);
                    $account = CashAccount::findOrFail((int) $data['cash_account_id']);
                    $opening = Money::parse((string) $data['opening_balance']);

                    try {
                        app(CashRegisterService::class)->openSession($unit, $account, $user, $opening);

                        Notification::make()
                            ->title('Caixa aberto com sucesso!')
                            ->body(sprintf('Sessão iniciada na gaveta "%s" com troco de %s.', $account->name, $opening->format()))
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Erro ao abrir caixa')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('movement')
                ->label('Sangria / Suprimento')
                ->icon(Heroicon::OutlinedArrowsRightLeft)
                ->color('info')
                ->visible(fn (): bool => $this->getActiveSession() !== null && (auth()->user()?->hasPermission('cash_register.operate') || auth()->user()?->isSuperAdmin()))
                ->form([
                    Select::make('type')
                        ->label('Tipo de Movimentação')
                        ->options([
                            CashMovementType::Suprimento->value => 'Suprimento (Entrada de Troco / Reforço)',
                            CashMovementType::Sangria->value => 'Sangria (Retirada de Dinheiro para Cofre)',
                        ])
                        ->required()
                        ->default(CashMovementType::Sangria->value),
                    TextInput::make('amount')
                        ->label('Valor (R$)')
                        ->prefix('R$')
                        ->required(),
                    TextInput::make('reason')
                        ->label('Motivo / Justificativa')
                        ->required()
                        ->placeholder('Ex: Retirada de excesso para cofre / Reforço de moedas'),
                ])
                ->action(function (array $data): void {
                    $session = $this->getActiveSession();
                    if (! $session) {
                        return;
                    }

                    $user = auth()->user();
                    $type = CashMovementType::from((string) $data['type']);
                    $amount = Money::parse((string) $data['amount']);
                    $reason = (string) $data['reason'];

                    try {
                        app(CashRegisterService::class)->addMovement($session, $user, $type, $amount, $reason);

                        Notification::make()
                            ->title(sprintf('%s registrada com sucesso!', $type->label()))
                            ->body(sprintf('Valor: %s | Motivo: %s', $amount->format(), $reason))
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Erro ao registrar movimentação')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('closeSession')
                ->label('Fechar Caixa')
                ->icon(Heroicon::OutlinedLockClosed)
                ->color('warning')
                ->visible(fn (): bool => $this->getActiveSession() !== null && (auth()->user()?->hasPermission('cash_register.close') || auth()->user()?->isSuperAdmin() || auth()->user()?->hasPermission('cash_register.operate')))
                ->form(function (): array {
                    $session = $this->getActiveSession();
                    $expectedStr = $session ? $session->expected_balance_cents->format() : 'R$ 0,00';

                    return [
                        TextInput::make('counted_balance')
                            ->label('Valor Contado em Gaveta (R$)')
                            ->prefix('R$')
                            ->helperText(sprintf('Saldo esperado pelo sistema: %s. Conte o dinheiro físico em gaveta.', $expectedStr))
                            ->required(),
                        Textarea::make('closing_notes')
                            ->label('Observações do Fechamento')
                            ->placeholder('Justifique se houver qualquer diferença entre o esperado e o apurado.'),
                    ];
                })
                ->action(function (array $data): void {
                    $session = $this->getActiveSession();
                    if (! $session) {
                        return;
                    }

                    $user = auth()->user();
                    $counted = Money::parse((string) $data['counted_balance']);
                    $notes = isset($data['closing_notes']) ? (string) $data['closing_notes'] : null;

                    try {
                        $closed = app(CashRegisterService::class)->closeSession($session, $user, $counted, $notes);
                        $diff = $closed->difference_cents;
                        $diffMsg = $diff && ! $diff->isZero()
                            ? sprintf(' | Divergência: %s', $diff->format())
                            : ' | Sem divergências.';

                        Notification::make()
                            ->title('Caixa fechado com sucesso!')
                            ->body(sprintf('Saldo contado: %s%s', $counted->format(), $diffMsg))
                            ->color($diff && ! $diff->isZero() ? 'warning' : 'success')
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Erro ao fechar caixa')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('receiveCounter')
                ->label('Receber Atendimento')
                ->icon(Heroicon::OutlinedCreditCard)
                ->color('primary')
                ->visible(fn (): bool => auth()->user()?->hasPermission('receivables.receive') || auth()->user()?->isSuperAdmin())
                ->form(function (): array {
                    $unitId = $this->selectedUnitId;
                    $activeSession = $this->getActiveSession();

                    $appointments = Appointment::query()
                        ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
                        ->whereDate('starts_at', $this->selectedDate)
                        ->where('payment_status', '!=', PaymentStatus::Paid)
                        ->whereNotIn('status', [AppointmentStatus::Cancelled, AppointmentStatus::NoShow])
                        ->orderBy('starts_at')
                        ->get()
                        ->mapWithKeys(function (Appointment $apt): array {
                            $time = $apt->starts_at->format('H:i');
                            $title = $apt->bookable_title;
                            $patient = $apt->patient_name;
                            $price = $apt->final_price_cents->format();

                            return [$apt->id => "{$time} - {$patient} ({$title} - {$price})"];
                        })
                        ->all();

                    return [
                        Select::make('appointment_id')
                            ->label('Selecione o Atendimento do Dia')
                            ->options($appointments)
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if (! $state) {
                                    return;
                                }
                                $apt = Appointment::find($state);
                                if ($apt) {
                                    $receivable = Receivable::where('appointment_id', $apt->id)->first();
                                    $balance = $receivable ? $receivable->balance_cents->toDecimal() : $apt->final_price_cents->toDecimal();
                                    $set('amount', number_format((float) $balance, 2, ',', '.'));
                                }
                            }),
                        TextInput::make('amount')
                            ->label('Valor a Receber (R$)')
                            ->prefix('R$')
                            ->required(),
                        Select::make('payment_method_id')
                            ->label('Forma de Pagamento')
                            ->options(PaymentMethod::where('is_active', true)->pluck('name', 'id'))
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) use ($activeSession) {
                                if (! $state) {
                                    return;
                                }
                                $method = PaymentMethod::find($state);
                                if ($method && $method->type === PaymentMethodType::Cash && $activeSession) {
                                    $set('cash_account_id', $activeSession->cash_account_id);
                                }
                            }),
                        Select::make('cash_account_id')
                            ->label('Conta de Destino / Caixa')
                            ->options(
                                CashAccount::query()
                                    ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
                                    ->where('is_active', true)
                                    ->pluck('name', 'id')
                                    ->all()
                            )
                            ->default($activeSession?->cash_account_id)
                            ->required(),
                        Textarea::make('notes')
                            ->label('Observações do Recebimento')
                            ->placeholder('Opcional'),
                    ];
                })
                ->action(function (array $data): void {
                    $apt = Appointment::findOrFail((int) $data['appointment_id']);
                    $amount = Money::parse((string) $data['amount']);
                    $account = CashAccount::findOrFail((int) $data['cash_account_id']);
                    $method = PaymentMethod::findOrFail((int) $data['payment_method_id']);
                    $notes = isset($data['notes']) ? (string) $data['notes'] : null;
                    $user = auth()->user();

                    try {
                        $receivableService = app(ReceivableService::class);
                        $receivable = $receivableService->createFromAppointment($apt);
                        if (! $receivable) {
                            throw new \DomainException('Não foi possível gerar ou obter o título a receber deste agendamento.');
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
                            ->title('Recebimento concluído com sucesso!')
                            ->body(sprintf('Recebido %s via %s para o paciente %s.', $payment->amount_cents->format(), $method->name, $apt->patient_name))
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Erro ao registrar recebimento')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }

    public function getActiveSession(): ?CashRegisterSession
    {
        if (! $this->selectedUnitId) {
            return null;
        }

        return CashRegisterSession::query()
            ->where('clinic_unit_id', $this->selectedUnitId)
            ->where('status', CashRegisterStatus::Open)
            ->latest('id')
            ->first();
    }

    /**
     * @return array<string, mixed>
     */
    public function getViewData(): array
    {
        $unitId = $this->selectedUnitId;
        $activeSession = $this->getActiveSession();

        $appointments = Appointment::query()
            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
            ->whereDate('starts_at', $this->selectedDate)
            ->with(['client', 'professional', 'convenio'])
            ->orderBy('starts_at')
            ->get();

        $totalCount = $appointments->count();
        $paidCount = $appointments->where('payment_status', PaymentStatus::Paid)->count();
        $partialCount = $appointments->where('payment_status', PaymentStatus::Partial)->count();
        $pendingCount = $appointments->where('payment_status', PaymentStatus::Pending)->count();

        $units = auth()->user()?->isSuperAdmin()
            ? ClinicUnit::where('is_active', true)->pluck('name', 'id')->all()
            : [];

        return [
            'activeSession' => $activeSession,
            'appointments' => $appointments,
            'units' => $units,
            'totalCount' => $totalCount,
            'paidCount' => $paidCount,
            'partialCount' => $partialCount,
            'pendingCount' => $pendingCount,
        ];
    }
}
