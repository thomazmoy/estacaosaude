<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Exports\Finance\IncomeStatementExport;
use App\Models\ClinicUnit;
use App\Services\Finance\Export\FinancialPdfReportService;
use App\Services\Finance\FinancialReportService;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use UnitEnum;

class IncomeStatementPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Financeiro';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'DRE Gerencial';

    protected static ?string $title = 'Demonstrativo do Resultado do Exercício (DRE Gerencial)';

    protected string $view = 'filament.pages.income-statement-page';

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
            $this->selectedUnitId = null; // null = Todas as unidades (Consolidado)
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function getDreData(): array
    {
        $start = Carbon::parse($this->startDate);
        $end = Carbon::parse($this->endDate);

        return app(FinancialReportService::class)->getIncomeStatement(
            $start,
            $end,
            $this->selectedUnitId
        );
    }

    /**
     * @return array<int, array{id: int|null, name: string}>
     */
    public function getUnitsProperty(): array
    {
        $user = auth()->user();
        if ($user && ! $user->isSuperAdmin()) {
            $unit = ClinicUnit::find($user->clinic_unit_id);

            return $unit ? [['id' => $unit->id, 'name' => $unit->name]] : [];
        }

        $units = ClinicUnit::where('is_active', true)->get()->map(fn (ClinicUnit $u) => ['id' => $u->id, 'name' => $u->name])->all();

        return array_merge([['id' => null, 'name' => 'Todas as Unidades (Consolidado)']], $units);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportPdf')
                ->label('Exportar PDF')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->color('danger')
                ->action(function () {
                    $start = Carbon::parse($this->startDate);
                    $end = Carbon::parse($this->endDate);

                    $pdf = app(FinancialPdfReportService::class)->generateIncomeStatementPdf(
                        $start,
                        $end,
                        $this->selectedUnitId
                    );

                    $filename = sprintf('dre-gerencial-%s-%s.pdf', $start->format('Ymd'), $end->format('Ymd'));

                    return response()->streamDownload(fn () => print ($pdf->output()), $filename);
                }),

            Action::make('exportExcel')
                ->label('Exportar Excel (.xlsx)')
                ->icon(Heroicon::OutlinedTableCells)
                ->color('success')
                ->action(function (): BinaryFileResponse {
                    $start = Carbon::parse($this->startDate);
                    $end = Carbon::parse($this->endDate);

                    $filename = sprintf('dre-gerencial-%s-%s.xlsx', $start->format('Ymd'), $end->format('Ymd'));

                    return Excel::download(
                        new IncomeStatementExport($start, $end, $this->selectedUnitId),
                        $filename
                    );
                }),
        ];
    }
}
