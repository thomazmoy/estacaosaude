<?php

declare(strict_types=1);

namespace App\Filament\Resources\Receivables\Schemas;

use App\Enums\ReceivableStatus;
use App\Models\Receivable;
use App\Support\Money;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ReceivableForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('ReceivableTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Identificação & Vínculos')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                Grid::make(3)->schema([
                                    Select::make('clinic_unit_id')
                                        ->label('Unidade da Clínica')
                                        ->relationship(
                                            'clinicUnit',
                                            'name',
                                            modifyQueryUsing: fn (Builder $query): Builder => auth()->user()?->isSuperAdmin()
                                                ? $query
                                                : $query->whereKey(auth()->user()?->clinic_unit_id),
                                        )
                                        ->default(fn (): ?int => auth()->user()?->clinic_unit_id)
                                        ->disabled(fn (): bool => ! (bool) auth()->user()?->isSuperAdmin())
                                        ->dehydrated()
                                        ->required(),

                                    Select::make('client_id')
                                        ->label('Paciente / Cliente')
                                        ->relationship('client', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->nullable(),

                                    Select::make('convenio_id')
                                        ->label('Convênio')
                                        ->relationship('convenio', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->nullable(),
                                ]),

                                Grid::make(2)->schema([
                                    TextInput::make('description')
                                        ->label('Descrição do Título')
                                        ->placeholder('Ex: Consulta Médica - Paciente João da Silva')
                                        ->required()
                                        ->maxLength(255),

                                    Select::make('financial_category_id')
                                        ->label('Categoria Financeira')
                                        ->relationship('financialCategory', 'name', modifyQueryUsing: fn (Builder $query): Builder => $query->where('type', 'income'))
                                        ->searchable()
                                        ->preload()
                                        ->nullable(),
                                ]),
                            ]),

                        Tab::make('Valores & Vencimento')
                            ->icon(Heroicon::OutlinedCurrencyDollar)
                            ->schema([
                                Grid::make(3)->schema([
                                    TextInput::make('original_amount_cents')
                                        ->label('Valor Original (R$)')
                                        ->placeholder('0,00')
                                        ->prefix('R$')
                                        ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->toDecimal() : ($state ? number_format((float) $state / 100, 2, '.', '') : '0.00'))
                                        ->dehydrateStateUsing(fn ($state): Money => Money::parse((string) ($state ?: '0')))
                                        ->required()
                                        ->disabled(fn (?Receivable $record): bool => (bool) $record?->id),

                                    DatePicker::make('due_date')
                                        ->label('Data de Vencimento')
                                        ->default(now())
                                        ->required(),

                                    Select::make('status')
                                        ->label('Status do Título')
                                        ->options(ReceivableStatus::class)
                                        ->default(ReceivableStatus::Open)
                                        ->disabled()
                                        ->dehydrated(),
                                ]),
                            ]),

                        Tab::make('Observações & Histórico')
                            ->icon(Heroicon::OutlinedClipboardDocumentList)
                            ->schema([
                                Textarea::make('notes')
                                    ->label('Observações Internas')
                                    ->placeholder('Informações complementares sobre o título ou negociação...')
                                    ->rows(4)
                                    ->columnSpanFull()
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }
}
