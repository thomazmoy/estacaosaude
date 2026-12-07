<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Enums\PayableStatus;
use App\Enums\ReceivableStatus;
use App\Enums\TransactionType;
use App\Models\ClinicUnit;
use App\Models\FinancialTransaction;
use App\Models\Payable;
use App\Models\Receivable;
use App\Support\Money;
use BackedEnum;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class CashFlowPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartLine;

    protected static string|UnitEnum|null $navigationGroup = 'Financeiro';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Fluxo de Caixa';

    protected static ?string $title = 'Fluxo de Caixa';

    protected string $view = 'filament.pages.cash-flow-page';

    public string $startDate;

    public string $endDate;

    public ?int $selectedUnitId = null;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->isSuperAdmin() || $user->hasPermission('finance.view') || $user->hasPermission('finance_reports.view'));
    }

    public function mount(): void
    {
        $this->startDate = Carbon::now()->startOfMonth()->toDateString();
        $this->endDate = Carbon::now()->endOfMonth()->toDateString();

        $user = auth()->user();
        if ($user && ! $user->isSuperAdmin()) {
            $this->selectedUnitId = $user->clinic_unit_id;
        } else {
            $this->selectedUnitId = ClinicUnit::where('is_headquarters', true)->value('id') ?? ClinicUnit::value('id');
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function getCashFlowData(): array
    {
        $unitId = $this->selectedUnitId;
        $start = Carbon::parse($this->startDate)->startOfDay();
        $end = Carbon::parse($this->endDate)->endOfDay();

        // 1. Entradas Realizadas (Livro-Caixa)
        $incomeTx = FinancialTransaction::query()
            ->when($unitId, fn ($q) => $q->where('clinic_unit_id', $unitId))
            ->where('type', TransactionType::Income)
            ->whereBetween('transaction_date', [$start->toDateString(), $end->toDateString()])
            ->sum('amount_cents');
        $realizedIncome = Money::fromCents((int) $incomeTx);

        // 2. Saídas Realizadas (Livro-Caixa)
        $expenseTx = FinancialTransaction::query()
            ->when($unitId, fn ($q) => $q->where('clinic_unit_id', $unitId))
            ->where('type', TransactionType::Expense)
            ->whereBetween('transaction_date', [$start->toDateString(), $end->toDateString()])
            ->sum('amount_cents');
        $realizedExpense = Money::fromCents((int) $expenseTx);

        // 3. Saldo Líquido Realizado
        $realizedNet = $realizedIncome->minus($realizedExpense);

        // 4. Entradas Previstas (Contas a Receber em Aberto)
        $receivablesOpen = Receivable::query()
            ->when($unitId, fn ($q) => $q->where('clinic_unit_id', $unitId))
            ->whereIn('status', [ReceivableStatus::Open, ReceivableStatus::Partial, ReceivableStatus::Overdue])
            ->whereBetween('due_date', [$start->toDateString(), $end->toDateString()])
            ->sum('balance_cents');
        $projectedIncome = Money::fromCents((int) $receivablesOpen);

        // 5. Saídas Previstas (Contas a Pagar em Aberto)
        $payablesOpen = Payable::query()
            ->when($unitId, fn ($q) => $q->where('clinic_unit_id', $unitId))
            ->whereIn('status', [PayableStatus::Open, PayableStatus::Partial, PayableStatus::Overdue])
            ->whereBetween('due_date', [$start->toDateString(), $end->toDateString()])
            ->sum('balance_cents');
        $projectedExpense = Money::fromCents((int) $payablesOpen);

        // 6. Projeção Total (Realizado + Previsto)
        $totalProjectedIncome = $realizedIncome->plus($projectedIncome);
        $totalProjectedExpense = $realizedExpense->plus($projectedExpense);
        $projectedNet = $totalProjectedIncome->minus($totalProjectedExpense);

        return [
            'realized_income' => $realizedIncome,
            'realized_expense' => $realizedExpense,
            'realized_net' => $realizedNet,
            'projected_income' => $projectedIncome,
            'projected_expense' => $projectedExpense,
            'total_projected_income' => $totalProjectedIncome,
            'total_projected_expense' => $totalProjectedExpense,
            'projected_net' => $projectedNet,
        ];
    }
}
