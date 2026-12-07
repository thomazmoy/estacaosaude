<?php

declare(strict_types=1);

namespace App\Filament\Pages\Reports;

use App\Exports\Patients\BirthdayClientsExport;
use App\Models\ClinicUnit;
use App\Services\Reports\PatientAnalyticsService;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class PatientsBirthdayReportPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCake;

    protected static string|UnitEnum|null $navigationGroup = 'Relatórios & Indicadores';

    protected static ?int $navigationSort = 8;

    protected static ?string $navigationLabel = 'Aniversariantes do Mês';

    protected static ?string $title = 'Aniversariantes do Mês & Relacionamento';

    protected string $view = 'filament.pages.reports.patients-birthday-report-page';

    public int $selectedMonth;

    public ?int $selectedUnitId = null;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->isSuperAdmin() || $user->hasPermission('reports.patients.view') || $user->hasPermission('clients.view') || $user->hasPermission('reports.view'));
    }

    public function mount(): void
    {
        $this->selectedMonth = (int) now()->format('n');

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
        return app(PatientAnalyticsService::class)->getBirthdayClientsReport(
            $this->selectedMonth,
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
            'months' => [
                1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
                5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
                9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro',
            ],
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

        $pdf = Pdf::loadView('reports.patients.birthday-clients-pdf', [
            'unit' => $unit,
            'report' => $report,
            'emittedAt' => now(),
            'emittedBy' => auth()->user(),
        ])->setPaper('a4', 'portrait');

        return response()->streamDownload(
            fn () => print ($pdf->output()),
            'aniversariantes-mes-'.$this->selectedMonth.'-'.now()->format('Y-m-d').'.pdf'
        );
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(
            new BirthdayClientsExport(
                $this->selectedMonth,
                $this->selectedUnitId
            ),
            'aniversariantes-mes-'.$this->selectedMonth.'-'.now()->format('Y-m-d').'.xlsx'
        );
    }
}
