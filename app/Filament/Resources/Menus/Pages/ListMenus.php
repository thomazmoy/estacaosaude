<?php

declare(strict_types=1);

namespace App\Filament\Resources\Menus\Pages;

use App\Filament\Resources\Menus\MenuResource;
use App\Models\Menu;
use App\Models\MenuItem;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;

class ListMenus extends ListRecords
{
    protected static string $resource = MenuResource::class;

    #[Url(as: 'grupo')]
    public ?int $viewingGroupId = null;

    public function getViewingGroup(): ?MenuItem
    {
        if (! $this->viewingGroupId) {
            return null;
        }

        return MenuItem::where('is_group', true)->find($this->viewingGroupId);
    }

    public function getTitle(): string
    {
        $group = $this->getViewingGroup();

        if ($group) {
            return "Itens do Grupo Dropdown: \"{$group->label}\"";
        }

        return 'Menus de Navegação';
    }

    public function getSubheading(): ?string
    {
        return null;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('backToBar')
                ->label('Voltar')
                ->icon(Heroicon::OutlinedArrowLeft)
                ->color('gray')
                ->visible(fn (): bool => (bool) $this->viewingGroupId)
                ->action(function (): void {
                    $this->viewingGroupId = null;
                }),

            Action::make('createGroup')
                ->label('Novo Grupo (Dropdown)')
                ->icon(Heroicon::OutlinedFolderPlus)
                ->color('primary')
                ->visible(fn (): bool => ! $this->viewingGroupId)
                ->modalHeading('Criar Novo Grupo Dropdown')
                ->modalDescription('Crie um grupo para agrupar múltiplos itens sob um menu suspenso (ex: Institucional).')
                ->form([
                    TextInput::make('label')
                        ->label('Nome do Grupo Dropdown')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('Ex: Institucional, Especialidades, Convênios'),
                    TextInput::make('order')
                        ->label('Ordem na Barra')
                        ->numeric()
                        ->default(fn () => (int) (MenuItem::whereNull('parent_id')->max('order') ?? 0) + 1),
                    Toggle::make('is_active')
                        ->label('Ativo na Barra de Navegação')
                        ->default(true),
                ])
                ->action(function (array $data): void {
                    $headerMenu = Menu::where('location', 'header')->first();

                    MenuItem::create([
                        'menu_id' => $headerMenu?->id ?? 1,
                        'parent_id' => null,
                        'is_group' => true,
                        'is_active' => (bool) ($data['is_active'] ?? true),
                        'label' => $data['label'],
                        'url' => null,
                        'order' => (int) ($data['order'] ?? 1),
                    ]);

                    Notification::make()
                        ->success()
                        ->title('Grupo Dropdown criado com sucesso!')
                        ->body("O grupo '{$data['label']}' foi adicionado à barra principal. Clique nele para gerenciar seus filhos.")
                        ->send();
                }),

            CreateAction::make('createItem')
                ->label('Novo Item de Link')
                ->icon(Heroicon::OutlinedPlus)
                ->color('primary')
                ->modalHeading(fn (): string => $this->viewingGroupId
                    ? "Novo Item de Link para \"{$this->getViewingGroup()?->label}\""
                    : 'Novo Item de Link')
                ->mutateFormDataUsing(function (array $data): array {
                    $data['menu_id'] = Menu::where('location', 'header')->value('id') ?? 1;

                    if ($this->viewingGroupId) {
                        $data['parent_id'] = $this->viewingGroupId;
                        $data['is_group'] = false;
                        $maxOrder = MenuItem::where('parent_id', $this->viewingGroupId)->max('order') ?? 0;
                        $data['order'] = $maxOrder + 1;
                    } else {
                        $data['parent_id'] = ! empty($data['parent_id']) ? (int) $data['parent_id'] : null;
                    }

                    return $data;
                }),

            Action::make('resetDefaults')
                ->label('Restaurar Padrões')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('gray')
                ->visible(fn (): bool => ! $this->viewingGroupId)
                ->requiresConfirmation()
                ->modalHeading('Restaurar Estrutura Padrão do Menu?')
                ->modalDescription('Isso restaurará o grupo Institucional e os itens oficiais na barra de navegação.')
                ->action(function (): void {
                    $headerMenu = Menu::where('location', 'header')->first();
                    if ($headerMenu) {
                        MenuItem::where('menu_id', $headerMenu->id)->delete();
                        $this->seedInitialHeaderItems($headerMenu);
                    }

                    Notification::make()
                        ->success()
                        ->title('Estrutura padrão restaurada!')
                        ->send();
                }),
        ];
    }

    protected function getTableQuery(): Builder
    {
        $query = parent::getTableQuery()
            ->whereHas('menu', fn ($q) => $q->where('location', 'header'));

        if ($this->viewingGroupId) {
            return $query->where('parent_id', $this->viewingGroupId)->orderBy('order');
        }

        return $query->whereNull('parent_id')->orderBy('order');
    }

    public function openGroup(int $groupId): void
    {
        $this->viewingGroupId = $groupId;
    }

    public function seedInitialHeaderItems(Menu $menu): void
    {
        $institucionalGroup = MenuItem::create([
            'menu_id' => $menu->id,
            'parent_id' => null,
            'is_group' => true,
            'is_active' => true,
            'system_key' => 'institucional',
            'label' => 'Institucional',
            'url' => null,
            'order' => 1,
        ]);

        $institucionalItems = [
            ['label' => 'Início', 'url' => '/', 'system_key' => 'inicio', 'order' => 1],
            ['label' => 'Sobre Nós', 'url' => '/sobre', 'system_key' => 'sobre', 'order' => 2],
            ['label' => 'Equipe Médica', 'url' => '/equipe', 'system_key' => 'equipe', 'order' => 3],
            ['label' => 'Blog da Saúde', 'url' => '/blog', 'system_key' => 'blog', 'order' => 4],
            ['label' => 'Contato', 'url' => '/contato', 'system_key' => 'contato', 'order' => 5],
        ];

        foreach ($institucionalItems as $item) {
            MenuItem::create([
                'menu_id' => $menu->id,
                'parent_id' => $institucionalGroup->id,
                'is_group' => false,
                'is_active' => true,
                'system_key' => $item['system_key'],
                'label' => $item['label'],
                'url' => $item['url'],
                'order' => $item['order'],
            ]);
        }

        $mainBarItems = [
            ['label' => 'Consultas', 'url' => '/consultas', 'system_key' => 'consultas', 'order' => 2],
            ['label' => 'Exames', 'url' => '/exames', 'system_key' => 'exames', 'order' => 3],
            ['label' => 'Terapias', 'url' => '/terapias', 'system_key' => 'terapias', 'order' => 4],
            ['label' => 'Odontologia', 'url' => '/odontologia', 'system_key' => 'odontologia', 'order' => 5],
            ['label' => 'Combos', 'url' => '/combos', 'system_key' => 'combos', 'order' => 6],
            ['label' => 'Unidades', 'url' => '/contato#nossas-unidades', 'system_key' => 'unidades', 'order' => 7],
            ['label' => 'Cartão de Benefícios', 'url' => '/cartao-de-beneficios', 'system_key' => 'cartao', 'order' => 8],
        ];

        foreach ($mainBarItems as $item) {
            MenuItem::create([
                'menu_id' => $menu->id,
                'parent_id' => null,
                'is_group' => false,
                'is_active' => true,
                'system_key' => $item['system_key'],
                'label' => $item['label'],
                'url' => $item['url'],
                'order' => $item['order'],
            ]);
        }
    }
}
