<?php

declare(strict_types=1);

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dados do Usuário')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nome Completo')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('email')
                                ->label('E-mail')
                                ->email()
                                ->required()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true),
                        ]),
                        Select::make('role_id')
                            ->label('Perfil de Acesso (RBAC)')
                            ->relationship('role', 'name')
                            ->preload()
                            ->searchable()
                            ->required()
                            ->helperText('Selecione o perfil que define as permissões e acessos deste usuário no painel.'),
                        Select::make('clinic_unit_id')
                            ->label('Unidade da Clínica')
                            ->relationship(
                                'clinicUnit',
                                'name',
                                modifyQueryUsing: fn (Builder $query): Builder => auth()->user()?->isSuperAdmin()
                                    ? $query
                                    : $query->whereKey(auth()->user()?->clinic_unit_id),
                            )
                            ->preload()
                            ->searchable()
                            ->default(fn (): ?int => auth()->user()?->isSuperAdmin() ? null : auth()->user()?->clinic_unit_id)
                            ->required(fn (Get $get): bool => ! (bool) $get('is_superadmin'))
                            ->helperText('Cada usuário pertence a uma única unidade. Somente o Superadministrador acessa todas.'),
                        TextInput::make('password')
                            ->label('Senha')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->maxLength(255),
                    ]),

                Section::make('Nível de Superadministrador')
                    ->description('Controle exclusivo de segurança e gestão total da aplicação.')
                    ->visible(fn () => (bool) auth()->user()?->isSuperAdmin())
                    ->schema([
                        Toggle::make('is_superadmin')
                            ->label('Superadministrador do Sistema')
                            ->helperText('Atenção: concede acesso irrestrito a todas as configurações, perfis de segurança e banco de dados.')
                            ->default(false)
                            ->live()
                            ->disabled(fn (?User $record): bool => $record?->id === auth()->id())
                            ->dehydrated(),
                    ]),
            ]);
    }
}
