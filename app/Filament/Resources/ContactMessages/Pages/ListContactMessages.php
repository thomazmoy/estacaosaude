<?php

declare(strict_types=1);

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Enums\ContactMessageStatus;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;

class ListContactMessages extends ListRecords
{
    protected static string $resource = ContactMessageResource::class;

    protected string $view = 'filament.resources.contact-messages.pages.list-contact-messages';

    #[Url(as: 'view')]
    public string $viewMode = 'table';

    public string $kanbanSearch = '';

    public function mount(): void
    {
        parent::mount();

        if (! request()->has('view')) {
            $this->viewMode = (string) session()->get('contact_messages_view_mode', 'table');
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
                    session()->put('contact_messages_view_mode', $this->viewMode);
                }),

            CreateAction::make(),
        ];
    }

    /**
     * @return array<string, array{status: ContactMessageStatus, title: string, dot_class: string, badge_class: string, container_class: string, items: array<ContactMessage>}>
     */
    public function getKanbanData(): array
    {
        $query = ContactMessage::query()
            ->latest('id');

        if (! empty(trim($this->kanbanSearch))) {
            $term = trim($this->kanbanSearch);
            $query->where(function ($q) use ($term): void {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhere('subject', 'like', "%{$term}%")
                    ->orWhere('message', 'like', "%{$term}%");
            });
        }

        $messages = $query->get();

        $columns = [
            ContactMessageStatus::New->value => [
                'status' => ContactMessageStatus::New,
                'title' => 'Novas Mensagens',
                'dot_class' => 'cb-dot-new',
                'badge_class' => 'cb-badge-new',
                'container_class' => 'cb-col-new',
                'items' => [],
            ],
            ContactMessageStatus::Contacted->value => [
                'status' => ContactMessageStatus::Contacted,
                'title' => 'Em Contato',
                'dot_class' => 'cb-dot-contacted',
                'badge_class' => 'cb-badge-contacted',
                'container_class' => 'cb-col-contacted',
                'items' => [],
            ],
            ContactMessageStatus::Finished->value => [
                'status' => ContactMessageStatus::Finished,
                'title' => 'Finalizadas',
                'dot_class' => 'cb-dot-finished',
                'badge_class' => 'cb-badge-finished',
                'container_class' => 'cb-col-finished',
                'items' => [],
            ],
            ContactMessageStatus::Cancelled->value => [
                'status' => ContactMessageStatus::Cancelled,
                'title' => 'Canceladas',
                'dot_class' => 'cb-dot-cancelled',
                'badge_class' => 'cb-badge-cancelled',
                'container_class' => 'cb-col-cancelled',
                'items' => [],
            ],
        ];

        foreach ($messages as $msg) {
            $key = $msg->status instanceof ContactMessageStatus ? $msg->status->value : (string) $msg->status;
            if (isset($columns[$key])) {
                $columns[$key]['items'][] = $msg;
            }
        }

        return $columns;
    }

    public function updateMessageStatus(int $messageId, string $newStatus): void
    {
        $message = ContactMessage::find($messageId);

        if (! $message) {
            return;
        }

        $validStatus = ContactMessageStatus::tryFrom($newStatus);

        if (! $validStatus) {
            return;
        }

        $updateData = [
            'status' => $validStatus,
        ];

        // Se passar para Em Contato ou Finalizado, marcar como lida se ainda não estiver
        if (! $message->is_read && in_array($validStatus, [ContactMessageStatus::Contacted, ContactMessageStatus::Finished], true)) {
            $updateData['is_read'] = true;
            $updateData['read_at'] = now();
        }

        $message->update($updateData);

        Notification::make()
            ->title("Mensagem de {$message->name} movida para: {$validStatus->label()}")
            ->success()
            ->send();
    }
}
