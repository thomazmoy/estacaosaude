<?php

declare(strict_types=1);

namespace App\Filament\Pages\Reports;

use App\Exports\Finance\AgingReceivablesExport;
use App\Models\ClinicUnit;
use App\Services\Reports\FinancialAnalyticsService;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class FinancialAgingReportPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|UnitEnum|null $navigationGroup = 'Relatórios & Indicadores';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Aging de Inadimplência';

    protected static ?string $title = 'Aging de Inadimplência (Contas em Atraso)';

    protected string $view = 'filament.pages.reports.financial-aging-report-page';

    public string $referenceDate;

    public ?int $selectedUnitId = null;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->isSuperAdmin() || $user->hasPermission('reports.financial.view') || $user->hasPermission('finance_reports.view') || $user->hasPermission('reports.view'));
    }

    public function mount(): void
    {
        $this->referenceDate = Carbon::today()->toDateString();

        $user = auth()->user();
        if ($user && ! $user->isSuperAdmin()) {
            $this->selectedUnitId = $user->clinic_unit_id;
        } else {
            $this->selectedUnitId = null;
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function getReportData(): array
    {
        return app(FinancialAnalyticsService::class)->getAgingReceivablesReport(
            $this->selectedUnitId,
            Carbon::parse($this->referenceDate)
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function getViewData(): array
    {
        return [
            'report' => $this->getReportData(),
            'units' => ClinicUnit::query()->pluck('name', 'id')->all(),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportPdf')
                ->label('Exportar PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action('exportPdf'),

            Action::make('exportExcel')
                ->label('Exportar Excel (.xlsx)')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action('exportExcel'),
        ];
    }

    public function exportPdf(): StreamedResponse
    {
        $unit = $this->selectedUnitId ? ClinicUnit::find($this->selectedUnitId) : null;
        $ref = Carbon::parse($this->referenceDate);
        $report = $this->getReportData();

        $pdf = Pdf::loadView('reports.finance.aging-receivables-pdf', [
            'unit' => $unit,
            'report' => $report,
            'referenceDate' => $ref,
            'emittedAt' => now(),
            'emittedBy' => auth()->user(),
        ])->setPaper('a4', 'portrait');

        return response()->streamDownload(
            fn () => print ($pdf->output()),
            'aging-inadimplencia-'.now()->format('Y-m-d').'.pdf'
        );
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(
            new AgingReceivablesExport(
                $this->selectedUnitId,
                Carbon::parse($this->referenceDate)
            ),
            'aging-inadimplencia-'.now()->format('Y-m-d').'.xlsx'
        );
    }
}
