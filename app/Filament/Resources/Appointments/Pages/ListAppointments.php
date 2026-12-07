<?php

declare(strict_types=1);

namespace App\Filament\Resources\Appointments\Pages;

use App\Enums\AppointmentStatus;
use App\Filament\Resources\Appointments\AppointmentResource;
use App\Models\Appointment;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;

class ListAppointments extends ListRecords
{
    protected static string $resource = AppointmentResource::class;

    protected string $view = 'filament.resources.appointments.pages.list-appointments';

    #[Url(as: 'view')]
    public string $viewMode = 'table';

    public string $kanbanSearch = '';

    public ?string $kanbanBookableType = null;

    public string $kanbanDatePreset = '7_dias';

    public ?string $kanbanDateStart = null;

    public ?string $kanbanDateEnd = null;

    public function mount(): void
    {
        parent::mount();

        if (! request()->has('view')) {
            $this->viewMode = (string) session()->get('appointments_view_mode', 'table');
        }

        $this->kanbanDatePreset = '7_dias';
        $this->kanbanDateStart = Carbon::today()->format('Y-m-d');
        $this->kanbanDateEnd = Carbon::today()->addDays(7)->format('Y-m-d');
    }

    public function updatedKanbanDatePreset(string $value): void
    {
        $this->kanbanDatePreset = $value;

        match ($value) {
            '7_dias' => [
                $this->kanbanDateStart = Carbon::today()->format('Y-m-d'),
                $this->kanbanDateEnd = Carbon::today()->addDays(7)->format('Y-m-d'),
            ],
            '14_dias' => [
                $this->kanbanDateStart = Carbon::today()->format('Y-m-d'),
                $this->kanbanDateEnd = Carbon::today()->addDays(14)->format('Y-m-d'),
            ],
            '1_mes' => [
                $this->kanbanDateStart = Carbon::today()->format('Y-m-d'),
                $this->kanbanDateEnd = Carbon::today()->addMonth()->format('Y-m-d'),
            ],
            '3_meses' => [
                $this->kanbanDateStart = Carbon::today()->format('Y-m-d'),
                $this->kanbanDateEnd = Carbon::today()->addMonths(3)->format('Y-m-d'),
            ],
            default => [
                $this->kanbanDateStart = null,
                $this->kanbanDateEnd = null,
            ],
        };
    }

    public function updatedKanbanDateStart(?string $value): void
    {
        $this->kanbanDateStart = ! empty($value) ? $value : null;
        $this->kanbanDatePreset = 'personalizado';
    }

    public function updatedKanbanDateEnd(?string $value): void
    {
        $this->kanbanDateEnd = ! empty($value) ? $value : null;
        $this->kanbanDatePreset = 'personalizado';
    }

    public function clearKanbanDateFilter(): void
    {
        $this->kanbanDatePreset = '7_dias';
        $this->kanbanDateStart = Carbon::today()->format('Y-m-d');
        $this->kanbanDateEnd = Carbon::today()->addDays(7)->format('Y-m-d');
        $this->kanbanSearch = '';
        $this->kanbanBookableType = null;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleViewMode')
                ->label(fn (): string => $this->viewMode === 'kanban' ? 'Modo Tabela' : 'Modo Kanban')
                ->icon(fn () => $this->viewMode === 'kanban' ? Heroicon::OutlinedTableCells : Heroicon::OutlinedViewColumns)
                ->color(fn (): string => $this->viewMode === 'kanban' ? 'primary' : 'gray')
                ->action(function (): void {
                    $this->viewMode = $this->viewMode === 'kanban' ? 'table' : 'kanban';
                    session()->put('appointments_view_mode', $this->viewMode);
                }),

            CreateAction::make(),
        ];
    }

    /**
     * @return array<string, array{status: AppointmentStatus, title: string, dot_class: string, badge_class: string, container_class: string, items: array<Appointment>}>
     */
    public function getKanbanData(): array
    {
        $query = Appointment::query()
            ->with(['professional.teamMember'])
            ->orderBy('starts_at', 'asc');

        if ($this->kanbanDatePreset !== 'todos') {
            $dateStart = $this->kanbanDateStart;
            $dateEnd = $this->kanbanDateEnd;

            if (empty($dateStart) && empty($dateEnd)) {
                match ($this->kanbanDatePreset) {
                    '7_dias' => [
                        $dateStart = Carbon::today()->format('Y-m-d'),
                        $dateEnd = Carbon::today()->addDays(7)->format('Y-m-d'),
                    ],
                    '14_dias' => [
                        $dateStart = Carbon::today()->format('Y-m-d'),
                        $dateEnd = Carbon::today()->addDays(14)->format('Y-m-d'),
                    ],
                    '1_mes' => [
                        $dateStart = Carbon::today()->format('Y-m-d'),
                        $dateEnd = Carbon::today()->addMonth()->format('Y-m-d'),
                    ],
                    '3_meses' => [
                        $dateStart = Carbon::today()->format('Y-m-d'),
                        $dateEnd = Carbon::today()->addMonths(3)->format('Y-m-d'),
                    ],
                    default => null,
                };
            }

            if (! empty($dateStart)) {
                $query->whereDate('starts_at', '>=', $dateStart);
            }

            if (! empty($dateEnd)) {
                $query->whereDate('starts_at', '<=', $dateEnd);
            }
        }

        if (! empty($this->kanbanBookableType)) {
            $query->where('bookable_type', $this->kanbanBookableType);
        }

        $term = trim($this->kanbanSearch);
        if (! empty($term)) {
            $query->where(function ($q) use ($term): void {
                $q->where('patient_name', 'like', "%{$term}%")
                    ->orWhere('patient_phone', 'like', "%{$term}%")
                    ->orWhere('verification_code', 'like', "%{$term}%")
                    ->orWhereHas('professional.teamMember', function ($sub) use ($term): void {
                        $sub->where('name', 'like', "%{$term}%");
                    });
            });
        }

        $appointments = $query->get();

        $columns = [
            AppointmentStatus::Pending->value => [
                'status' => AppointmentStatus::Pending,
                'title' => 'Pendente',
                'dot_class' => 'bg-amber-400',
                'badge_class' => 'bg-amber-500/10 text-amber-400 border-amber-500/30',
                'container_class' => 'border-amber-500/30 bg-amber-950/10',
                'items' => [],
            ],
            AppointmentStatus::Confirmed->value => [
                'status' => AppointmentStatus::Confirmed,
                'title' => 'Confirmado',
                'dot_class' => 'bg-sky-400',
                'badge_class' => 'bg-sky-500/10 text-sky-400 border-sky-500/30',
                'container_class' => 'border-sky-500/30 bg-sky-950/10',
                'items' => [],
            ],
            AppointmentStatus::Completed->value => [
                'status' => AppointmentStatus::Completed,
                'title' => 'Realizado',
                'dot_class' => 'bg-emerald-400',
                'badge_class' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30',
                'container_class' => 'border-emerald-500/30 bg-emerald-950/10',
                'items' => [],
            ],
            AppointmentStatus::NoShow->value => [
                'status' => AppointmentStatus::NoShow,
                'title' => 'Não Compareceu',
                'dot_class' => 'bg-slate-400',
                'badge_class' => 'bg-slate-500/10 text-slate-400 border-slate-500/30',
                'container_class' => 'border-slate-700/60 bg-slate-900/30',
                'items' => [],
            ],
            AppointmentStatus::Cancelled->value => [
                'status' => AppointmentStatus::Cancelled,
                'title' => 'Cancelado',
                'dot_class' => 'bg-rose-400',
                'badge_class' => 'bg-rose-500/10 text-rose-400 border-rose-500/30',
                'container_class' => 'border-rose-500/30 bg-rose-950/10',
                'items' => [],
            ],
        ];

        foreach ($appointments as $apt) {
            $key = $apt->status instanceof AppointmentStatus ? $apt->status->value : (string) $apt->status;
            if (isset($columns[$key])) {
                $columns[$key]['items'][] = $apt;
            }
        }

        return $columns;
    }

    public function updateAppointmentStatus(int $appointmentId, string $newStatus): void
    {
        $appointment = Appointment::find($appointmentId);

        if (! $appointment) {
            return;
        }

        $validStatus = AppointmentStatus::tryFrom($newStatus);

        if (! $validStatus) {
            return;
        }

        $appointment->update([
            'status' => $validStatus,
        ]);

        Notification::make()
            ->title("Agendamento de {$appointment->patient_name} movido para: {$validStatus->label()}")
            ->success()
            ->send();
    }
}
