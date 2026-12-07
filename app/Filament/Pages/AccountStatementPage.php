<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Enums\TransactionType;
use App\Models\CashAccount;
use App\Models\FinancialTransaction;
use App\Services\Finance\PayableService;
use App\Support\Money;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class AccountStatementPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static string|UnitEnum|null $navigationGroup = 'Financeiro';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Extrato de Contas';

    protected static ?string $title = 'Extrato e Movimentação de Contas';

    protected string $view = 'filament.pages.account-statement-page';

    public ?int $selectedAccountId = null;

    public string $startDate;

    public string $endDate;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->isSuperAdmin() || $user->hasPermission('finance.view') || $user->hasPermission('cash_register.view'));
    }

    public function mount(): void
    {
        $this->startDate = Carbon::now()->startOfMonth()->toDateString();
        $this->endDate = Carbon::now()->endOfMonth()->toDateString();

        $user = auth()->user();
        $isNotSuperAdmin = $user && ! $user->isSuperAdmin();
        $unitId = $user ? $user->clinic_unit_id : null;

        $account = CashAccount::query()
            ->when($unitId && $isNotSuperAdmin, fn ($q) => $q->where('clinic_unit_id', $unitId))
            ->where('is_active', true)
            ->first();

        $this->selectedAccountId = $account?->id;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('transfer')
                ->label('Transferência entre Contas')
                ->icon('heroicon-o-arrows-right-left')
                ->color('primary')
                ->modalHeading('Nova Transferência entre Contas')
                ->form([
                    Select::make('from_cash_account_id')
                        ->label('Conta de Origem (Saída)')
                        ->options(fn (): array => CashAccount::where('is_active', true)->pluck('name', 'id')->all())
                        ->required(),
                    Select::make('to_cash_account_id')
                        ->label('Conta de Destino (Entrada)')
                        ->options(fn (): array => CashAccount::where('is_active', true)->pluck('name', 'id')->all())
                        ->required(),
                    TextInput::make('amount')
                        ->label('Valor da Transferência (R$)')
                        ->placeholder('0,00')
                        ->required(),
                    DatePicker::make('transfer_date')
                        ->label('Data da Transferência')
                        ->default(now())
                        ->required(),
                    Textarea::make('description')
                        ->label('Motivo / Descrição')
                        ->placeholder('Ex: Suprimento do Caixa Balcão via Conta Bancária')
                        ->required()
                        ->rows(2),
                ])
                ->action(function (array $data): void {
                    $from = CashAccount::findOrFail($data['from_cash_account_id']);
                    $to = CashAccount::findOrFail($data['to_cash_account_id']);
                    $amount = Money::parse((string) $data['amount']);

                    app(PayableService::class)->transfer(
                        fromAccount: $from,
                        toAccount: $to,
                        amount: $amount,
                        transferDate: $data['transfer_date'],
                        description: (string) $data['description'],
                        user: auth()->user()
                    );

                    Notification::make()
                        ->title('Transferência realizada com sucesso!')
                        ->success()
                        ->send();
                }),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getStatementData(): array
    {
        if (! $this->selectedAccountId) {
            return [
                'account' => null,
                'transactions' => collect(),
                'initial_balance' => Money::zero(),
                'final_balance' => Money::zero(),
            ];
        }

        $account = CashAccount::find($this->selectedAccountId);
        if (! $account) {
            return [
                'account' => null,
                'transactions' => collect(),
                'initial_balance' => Money::zero(),
                'final_balance' => Money::zero(),
            ];
        }

        $start = Carbon::parse($this->startDate)->startOfDay();
        $end = Carbon::parse($this->endDate)->endOfDay();

        // Saldo anterior ao período
        $previousIncome = FinancialTransaction::where('cash_account_id', $account->id)
            ->where('type', TransactionType::Income)
            ->whereDate('transaction_date', '<', $start->toDateString())
            ->sum('amount_cents');

        $previousExpense = FinancialTransaction::where('cash_account_id', $account->id)
            ->where('type', TransactionType::Expense)
            ->whereDate('transaction_date', '<', $start->toDateString())
            ->sum('amount_cents');

        $runningBalanceCents = (int) $previousIncome - (int) $previousExpense;
        $initialBalance = Money::fromCents($runningBalanceCents);

        // Transações do período ordenadas cronologicamente
        $transactions = FinancialTransaction::where('cash_account_id', $account->id)
            ->whereBetween('transaction_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('transaction_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $rows = collect();
        foreach ($transactions as $tx) {
            if ($tx->type === TransactionType::Income) {
                $runningBalanceCents += $tx->amount_cents->cents;
            } else {
                $runningBalanceCents -= $tx->amount_cents->cents;
            }

            $rows->push([
                'id' => $tx->id,
                'date' => $tx->transaction_date->format('d/m/Y'),
                'description' => $tx->description,
                'category' => $tx->financialCategory->name ?? 'Geral',
                'type' => $tx->type,
                'amount' => $tx->amount_cents,
                'running_balance' => Money::fromCents($runningBalanceCents),
            ]);
        }

        return [
            'account' => $account,
            'transactions' => $rows,
            'initial_balance' => $initialBalance,
            'final_balance' => Money::fromCents($runningBalanceCents),
        ];
    }
}
