<?php

declare(strict_types=1);

namespace App\Filament\Resources\Payables\Schemas;

use App\Enums\RecurrenceFrequency;
use App\Models\Payable;
use App\Support\Money;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class PayableForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('PayableTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Dados da Despesa')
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

                                    Select::make('supplier_id')
                                        ->label('Fornecedor / Beneficiário')
                                        ->relationship('supplier', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->nullable(),

                                    Select::make('cost_center_id')
                                        ->label('Centro de Custo')
                                        ->relationship('costCenter', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->nullable(),
                                ]),

                                Grid::make(2)->schema([
                                    TextInput::make('description')
                                        ->label('Descrição da Despesa')
                                        ->placeholder('Ex: Fornecimento de Luvas e Máscaras Descartáveis')
                                        ->required()
                                        ->maxLength(255),

                                    Select::make('financial_category_id')
                                        ->label('Categoria Financeira (Despesa)')
                                        ->relationship('financialCategory', 'name', modifyQueryUsing: fn (Builder $query): Builder => $query->where('type', 'expense'))
                                        ->searchable()
                                        ->preload()
                                        ->required(),
                                ]),

                                Grid::make(3)->schema([
                                    TextInput::make('document_number')
                                        ->label('Nº do Documento / Nota / Boleto')
                                        ->placeholder('Ex: NF-e 1234')
                                        ->maxLength(100),

                                    DatePicker::make('due_date')
                                        ->label('Data de Vencimento')
                                        ->default(now())
                                        ->required(),

                                    DatePicker::make('competence_date')
                                        ->label('Data de Competência')
                                        ->default(now()),
                                ]),
                            ]),

                        Tab::make('Valores & Encargos')
                            ->icon(Heroicon::OutlinedCurrencyDollar)
                            ->schema([
                                Grid::make(4)->schema([
                                    TextInput::make('original_amount_cents')
                                        ->label('Valor Original (R$)')
                                        ->placeholder('0,00')
                                        ->prefix('R$')
                                        ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->toDecimal() : ($state ? number_format((float) $state / 100, 2, '.', '') : '0.00'))
                                        ->dehydrateStateUsing(fn ($state): Money => Money::parse((string) ($state ?: '0')))
                                        ->required()
                                        ->disabled(fn (?Payable $record): bool => (bool) $record?->id),

                                    TextInput::make('discount_cents')
                                        ->label('Desconto Obtido (R$)')
                                        ->placeholder('0,00')
                                        ->prefix('R$')
                                        ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->toDecimal() : '0.00')
                                        ->dehydrateStateUsing(fn ($state): Money => Money::parse((string) ($state ?: '0')))
                                        ->disabled(fn (?Payable $record): bool => (bool) $record?->id),

                                    TextInput::make('interest_cents')
                                        ->label('Juros (R$)')
                                        ->placeholder('0,00')
                                        ->prefix('R$')
                                        ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->toDecimal() : '0.00')
                                        ->dehydrateStateUsing(fn ($state): Money => Money::parse((string) ($state ?: '0')))
                                        ->disabled(fn (?Payable $record): bool => (bool) $record?->id),

                                    TextInput::make('fine_cents')
                                        ->label('Multa (R$)')
                                        ->placeholder('0,00')
                                        ->prefix('R$')
                                        ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->toDecimal() : '0.00')
                                        ->dehydrateStateUsing(fn ($state): Money => Money::parse((string) ($state ?: '0')))
                                        ->disabled(fn (?Payable $record): bool => (bool) $record?->id),
                                ]),
                            ]),

                        Tab::make('Recorrência & Anexo')
                            ->icon(Heroicon::OutlinedPaperClip)
                            ->schema([
                                Grid::make(2)->schema([
                                    Toggle::make('is_recurrent')
                                        ->label('Despesa Recorrente (Gera títulos automáticos periodicamente)')
                                        ->reactive(),

                                    Select::make('recurrence_frequency')
                                        ->label('Frequência da Recorrência')
                                        ->options(RecurrenceFrequency::class)
                                        ->visible(fn ($get): bool => (bool) $get('is_recurrent')),
                                ]),

                                FileUpload::make('attachment_path')
                                    ->label('Anexo do Boleto / Comprovante (PDF ou Imagem)')
                                    ->disk('public')
                                    ->directory('payables')
                                    ->acceptedFileTypes(['application/pdf', 'image/*'])
                                    ->maxSize(5120),

                                Textarea::make('notes')
                                    ->label('Observações Adicionais')
                                    ->placeholder('Informações complementares para conferência financeira...')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
