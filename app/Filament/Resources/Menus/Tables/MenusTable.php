<?php

declare(strict_types=1);

namespace App\Filament\Resources\Menus\Tables;

use App\Models\MenuItem;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class MenusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->reorderable('order')
            ->defaultSort('order')
            ->recordAction(fn (MenuItem $record): string => $record->is_group ? 'viewGroupChildren' : 'edit')
            ->columns([
                TextColumn::make('order')
                    ->label('Ordem')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('label')
                    ->label('Item de Menu / Grupo')
                    ->searchable()
                    ->sortable()
                    ->weight(fn (MenuItem $record): string => $record->is_group ? 'bold' : 'normal')
                    ->formatStateUsing(function (string $state, MenuItem $record): string {
                        if ($record->is_group) {
                            return '📁 Grupo Dropdown: "'.mb_strtoupper($state).'"';
                        }

                        $displayLabel = $record->isBenefitCard()
                            ? SiteSetting::current()->benefit_card_title
                            : $state;

                        if ($record->parent_id) {
                            return '↳ '.$displayLabel;
                        }

                        return '🔗 '.$displayLabel;
                    })
                    ->description(function (MenuItem $record): ?string {
                        if ($record->is_group) {
                            $count = $record->children()->count();

                            return "{$count} ".($count === 1 ? 'filho' : 'filhos');
                        }

                        if ($record->isBenefitCard()) {
                            return 'Nome gerenciado em Configurações da Clínica';
                        }

                        if ($record->parent_id) {
                            return null;
                        }

                        return 'Exibido diretamente na barra principal do site';
                    }),

                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->state(function (MenuItem $record): string {
                        if ($record->is_group) {
                            return 'Grupo Dropdown';
                        }
                        if ($record->parent_id) {
                            return 'Filho de Dropdown';
                        }

                        return 'Link da Barra';
                    })
                    ->color(function (MenuItem $record): string {
                        if ($record->is_group) {
                            return 'primary';
                        }
                        if ($record->parent_id) {
                            return 'info';
                        }

                        return 'gray';
                    }),

                TextColumn::make('url')
                    ->label('URL de Destino')
                    ->placeholder('(Menu Dropdown)')
                    ->searchable()
                    ->limit(35),

                ToggleColumn::make('is_active')
                    ->label('Ativo'),

                TextColumn::make('target')
                    ->label('Destino do Clique')
                    ->badge()
                    ->state(function (MenuItem $record): ?string {
                        if ($record->is_group) {
                            return null;
                        }

                        return $record->target === '_blank' ? 'Nova Aba' : 'Mesma Janela';
                    })
                    ->color(fn (?string $state): string => $state === 'Nova Aba' ? 'warning' : 'gray')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                // Ação para abrir os filhos do grupo
                Action::make('viewGroupChildren')
                    ->label('Ver / Reordenar Filhos')
                    ->tooltip('Clique para ver a lista de filhos deste grupo e alterar a ordem')
                    ->icon(Heroicon::OutlinedListBullet)
                    ->color('primary')
                    ->visible(fn (MenuItem $record): bool => (bool) $record->is_group)
                    ->action(function (MenuItem $record, $livewire): void {
                        $livewire->viewingGroupId = $record->id;
                    }),

                // Ação para mover um filho para fora do grupo
                Action::make('moveToBar')
                    ->label('Tirar do Grupo')
                    ->tooltip('Mover para a Barra Principal (como link avulso)')
                    ->icon(Heroicon::OutlinedArrowUpRight)
                    ->color('gray')
                    ->visible(fn (MenuItem $record): bool => (bool) $record->parent_id)
                    ->requiresConfirmation()
                    ->modalHeading(fn (MenuItem $record): string => "Tirar '{$record->label}' do Grupo?")
                    ->modalDescription('O item será movido para a Barra Principal como um link avulso.')
                    ->action(function (MenuItem $record): void {
                        $maxRootOrder = MenuItem::where('menu_id', $record->menu_id)
                            ->whereNull('parent_id')
                            ->max('order') ?? 0;

                        $record->update([
                            'parent_id' => null,
                            'order' => $maxRootOrder + 1,
                        ]);

                        Notification::make()
                            ->success()
                            ->title('Item movido para a Barra Principal!')
                            ->body("O item '{$record->label}' agora é um link avulso na barra principal.")
                            ->send();
                    }),

                // Ação para mover um item avulso para um grupo dropdown
                Action::make('moveToGroup')
                    ->label('Mover para Grupo')
                    ->icon(Heroicon::OutlinedFolderArrowDown)
                    ->color('gray')
                    ->visible(fn (MenuItem $record): bool => ! $record->is_group)
                    ->form([
                        Select::make('parent_id')
                            ->label('Selecione o Grupo Dropdown de Destino')
                            ->options(function (MenuItem $record) {
                                return [
                                    '' => 'Barra Principal (Sem Grupo)',
                                ] + MenuItem::where('menu_id', $record->menu_id)
                                    ->where('is_group', true)
                                    ->where('id', '!=', $record->id)
                                    ->pluck('label', 'id')
                                    ->toArray();
                            })
                            ->default(fn (MenuItem $record) => $record->parent_id ?? '')
                            ->selectablePlaceholder(false),
                    ])
                    ->action(function (MenuItem $record, array $data): void {
                        $targetGroupId = ! empty($data['parent_id']) ? (int) $data['parent_id'] : null;

                        $maxOrder = MenuItem::where('menu_id', $record->menu_id)
                            ->where('parent_id', $targetGroupId)
                            ->where('id', '!=', $record->id)
                            ->max('order') ?? 0;

                        $record->update([
                            'parent_id' => $targetGroupId,
                            'order' => $maxOrder + 1,
                        ]);

                        $destination = $targetGroupId ? MenuItem::find($targetGroupId)?->label : 'Barra Principal';

                        Notification::make()
                            ->success()
                            ->title('Item movido com sucesso!')
                            ->body("O item '{$record->label}' agora pertence a '{$destination}'.")
                            ->send();
                    }),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
