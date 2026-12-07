<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardLeads\Pages;

use App\Enums\BenefitLeadStatus;
use App\Filament\Resources\BenefitCardLeads\BenefitCardLeadResource;
use App\Models\BenefitCardLead;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;

class ListBenefitCardLeads extends ListRecords
{
    protected static string $resource = BenefitCardLeadResource::class;

    protected string $view = 'filament.resources.benefit-card-leads.pages.list-benefit-card-leads';

    #[Url(as: 'view')]
    public string $viewMode = 'table';

    public string $kanbanSearch = '';

    public function mount(): void
    {
        parent::mount();

        if (! request()->has('view')) {
            $this->viewMode = (string) session()->get('benefit_card_leads_view_mode', 'table');
        }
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
                    session()->put('benefit_card_leads_view_mode', $this->viewMode);
                }),

            CreateAction::make(),
        ];
    }

    /**
     * @return array<string, array{status: BenefitLeadStatus, title: string, dot_class: string, badge_class: string, container_class: string, items: array<BenefitCardLead>}>
     */
    public function getKanbanData(): array
    {
        $query = BenefitCardLead::query()
            ->with(['plan'])
            ->latest('id');

        if (! empty(trim($this->kanbanSearch))) {
            $term = trim($this->kanbanSearch);
            $query->where(function ($q) use ($term): void {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhereHas('plan', function ($sub) use ($term): void {
                        $sub->where('title', 'like', "%{$term}%");
                    });
            });
        }

        $leads = $query->get();

        $columns = [
            BenefitLeadStatus::New->value => [
                'status' => BenefitLeadStatus::New,
                'title' => 'Novos Leads',
                'dot_class' => 'cb-dot-new',
                'badge_class' => 'cb-badge-new',
                'container_class' => 'cb-col-new',
                'items' => [],
            ],
            BenefitLeadStatus::Contacted->value => [
                'status' => BenefitLeadStatus::Contacted,
                'title' => 'Em Contato',
                'dot_class' => 'cb-dot-contacted',
                'badge_class' => 'cb-badge-contacted',
                'container_class' => 'cb-col-contacted',
                'items' => [],
            ],
            BenefitLeadStatus::Converted->value => [
                'status' => BenefitLeadStatus::Converted,
                'title' => 'Adesão Concluída',
                'dot_class' => 'cb-dot-converted',
                'badge_class' => 'cb-badge-converted',
                'container_class' => 'cb-col-converted',
                'items' => [],
            ],
            BenefitLeadStatus::Cancelled->value => [
                'status' => BenefitLeadStatus::Cancelled,
                'title' => 'Cancelado / Sem Interesse',
                'dot_class' => 'cb-dot-cancelled',
                'badge_class' => 'cb-badge-cancelled',
                'container_class' => 'cb-col-cancelled',
                'items' => [],
            ],
        ];

        foreach ($leads as $lead) {
            $key = $lead->status instanceof BenefitLeadStatus ? $lead->status->value : (string) $lead->status;
            if (isset($columns[$key])) {
                $columns[$key]['items'][] = $lead;
            }
        }

        return $columns;
    }

    public function updateLeadStatus(int $leadId, string $newStatus): void
    {
        $lead = BenefitCardLead::find($leadId);

        if (! $lead) {
            return;
        }

        $validStatus = BenefitLeadStatus::tryFrom($newStatus);

        if (! $validStatus) {
            return;
        }

        $lead->update([
            'status' => $validStatus,
        ]);

        Notification::make()
            ->title("Lead {$lead->name} movido para: {$validStatus->label()}")
            ->success()
            ->send();
    }
}
