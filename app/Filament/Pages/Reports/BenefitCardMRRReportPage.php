<?php

declare(strict_types=1);

namespace App\Filament\Pages\Reports;

use App\Exports\Patients\BenefitCardSubscriptionsReportExport;
use App\Models\ClinicUnit;
use App\Services\Reports\PatientAnalyticsService;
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

class BenefitCardMRRReportPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static string|UnitEnum|null $navigationGroup = 'Relatórios & Indicadores';

    protected static ?int $navigationSort = 9;

    protected static ?string $navigationLabel = 'Cartão Clube & MRR';

    protected static ?string $title = 'Cartão Clube & Receita Recorrente (MRR)';

    protected string $view = 'filament.pages.reports.benefit-card-mrr-report-page';

    public string $startDate;

    public string $endDate;

    public ?int $selectedUnitId = null;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->isSuperAdmin() || $user->hasPermission('reports.patients.view') || $user->hasPermission('benefits.view') || $user->hasPermission('reports.view'));
    }

    public function mount(): void
    {
        $this->startDate = Carbon::now()->startOfMonth()->toDateString();
        $this->endDate = Carbon::now()->endOfMonth()->toDateString();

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
        return app(PatientAnalyticsService::class)->getBenefitCardMRRReport(
            Carbon::parse($this->startDate)->startOfDay(),
            Carbon::parse($this->endDate)->endOfDay(),
            $this->selectedUnitId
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
        $report = $this->getReportData();
        $start = Carbon::parse($this->startDate);
        $end = Carbon::parse($this->endDate);

        $pdf = Pdf::loadView('reports.patients.benefit-card-mrr-pdf', [
            'unit' => $unit,
            'report' => $report,
            'startDate' => $start,
            'endDate' => $end,
            'emittedAt' => now(),
            'emittedBy' => auth()->user(),
        ])->setPaper('a4', 'portrait');

        return response()->streamDownload(
            fn () => print ($pdf->output()),
            'cartao-clube-mrr-'.now()->format('Y-m-d').'.pdf'
        );
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(
            new BenefitCardSubscriptionsReportExport(
                Carbon::parse($this->startDate),
                Carbon::parse($this->endDate),
                $this->selectedUnitId
            ),
            'cartao-clube-mrr-'.now()->format('Y-m-d').'.xlsx'
        );
    }
}
