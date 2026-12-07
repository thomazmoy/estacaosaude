<?php

declare(strict_types=1);

namespace App\Filament\Pages\Reports;

use App\Exports\Clinical\NoShowReportExport;
use App\Models\ClinicUnit;
use App\Models\Professional;
use App\Services\Reports\ClinicalReportService;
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

class ClinicalNoShowReportPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Relatórios & Indicadores';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Faltas & No-Show';

    protected static ?string $title = 'Relatório de Faltas & No-Show';

    protected string $view = 'filament.pages.reports.clinical-no-show-report-page';

    public string $startDate;

    public string $endDate;

    public ?int $selectedUnitId = null;

    public ?int $selectedProfessionalId = null;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->isSuperAdmin() || $user->hasPermission('reports.clinical.view') || $user->hasPermission('reports.view'));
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
        return app(ClinicalReportService::class)->getNoShowReport(
            Carbon::parse($this->startDate)->startOfDay(),
            Carbon::parse($this->endDate)->endOfDay(),
            $this->selectedUnitId,
            $this->selectedProfessionalId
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
            'professionals' => Professional::query()->with('teamMember')->get()->mapWithKeys(
                fn ($p) => [$p->id => ($p->teamMember?->name ?? 'Profissional #'.$p->id).' ('.($p->crm ? 'CRM: '.$p->crm : 'S/ CRM').')']
            )->all(),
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

        $pdf = Pdf::loadView('reports.clinical.no-show-pdf', [
            'unit' => $unit,
            'report' => $report,
            'startDate' => $start,
            'endDate' => $end,
            'emittedAt' => now(),
            'emittedBy' => auth()->user(),
        ])->setPaper('a4', 'portrait');

        return response()->streamDownload(
            fn () => print ($pdf->output()),
            'relatorio-no-show-'.now()->format('Y-m-d').'.pdf'
        );
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(
            new NoShowReportExport(
                Carbon::parse($this->startDate),
                Carbon::parse($this->endDate),
                $this->selectedUnitId,
                $this->selectedProfessionalId
            ),
            'relatorio-no-show-'.now()->format('Y-m-d').'.xlsx'
        );
    }
}
