<?php

declare(strict_types=1);

namespace App\Filament\Resources\Suppliers\Schemas;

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

class SupplierForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('SupplierTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Identificação do Fornecedor')
                            ->icon(Heroicon::OutlinedBuildingOffice)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('Razão Social / Nome')
                                        ->placeholder('Ex: Distribuidora Hospitalar Silva LTDA')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('trade_name')
                                        ->label('Nome Fantasia')
                                        ->placeholder('Ex: Hospitalar Silva')
                                        ->maxLength(255),
                                ]),

                                Grid::make(3)->schema([
                                    TextInput::make('document')
                                        ->label('CNPJ / CPF')
                                        ->placeholder('00.000.000/0000-00')
                                        ->maxLength(50),

                                    Select::make('clinic_unit_id')
                                        ->label('Unidade Exclusiva')
                                        ->relationship(
                                            'clinicUnit',
                                            'name',
                                            modifyQueryUsing: fn (Builder $query): Builder => auth()->user()?->isSuperAdmin()
                                                ? $query
                                                : $query->whereKey(auth()->user()?->clinic_unit_id),
                                        )
                                        ->default(fn (): ?int => auth()->user()?->isSuperAdmin() ? null : auth()->user()?->clinic_unit_id)
                                        ->placeholder('Todas as Unidades (Geral)')
                                        ->nullable()
                                        ->helperText('Deixe vazio caso atenda todas as unidades da clínica.'),

                                    Toggle::make('is_active')
                                        ->label('Fornecedor Ativo')
                                        ->default(true),
                                ]),
                            ]),

                        Tab::make('Contato & Localização')
                            ->icon(Heroicon::OutlinedPhone)
                            ->schema([
                                Grid::make(3)->schema([
                                    TextInput::make('contact_person')
                                        ->label('Pessoa de Contato / Representante')
                                        ->placeholder('Ex: Carlos Eduardo')
                                        ->maxLength(255),

                                    TextInput::make('phone')
                                        ->label('Telefone / WhatsApp')
                                        ->placeholder('(00) 00000-0000')
                                        ->tel()
                                        ->maxLength(50),

                                    TextInput::make('email')
                                        ->label('E-mail Comercial')
                                        ->placeholder('contato@fornecedor.com.br')
                                        ->email()
                                        ->maxLength(255),
                                ]),

                                Textarea::make('address')
                                    ->label('Endereço Completo')
                                    ->placeholder('Rua, Número, Bairro, Cidade - UF, CEP')
                                    ->rows(2)
                                    ->columnSpanFull()
                                    ->nullable(),

                                Textarea::make('notes')
                                    ->label('Observações Internas')
                                    ->placeholder('Condições comerciais, prazos de entrega, chave PIX para pagamentos...')
                                    ->rows(3)
                                    ->columnSpanFull()
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }
}
