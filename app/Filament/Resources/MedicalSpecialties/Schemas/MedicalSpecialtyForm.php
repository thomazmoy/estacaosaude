<?php

declare(strict_types=1);

namespace App\Filament\Resources\MedicalSpecialties\Schemas;

use App\Models\MedicalSpecialty;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class MedicalSpecialtyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dados da Área / Especialidade')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nome da Área / Especialidade')
                            ->placeholder('Ex: Cardiologia, Fisioterapia, Odontologia, Diagnóstico por Imagem, Check-up...')
                            ->required()
                            ->maxLength(100)
                            ->unique(MedicalSpecialty::class, 'name', ignoreRecord: true)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, $state, callable $set): void {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),

                        TextInput::make('slug')
                            ->label('Slug / Identificador Amigável')
                            ->placeholder('Ex: cardiologia, fisioterapia, odontologia')
                            ->helperText('Identificador textual em minúsculas usado em URLs e referências.')
                            ->maxLength(100)
                            ->nullable(),
                    ]),
            ]);
    }
}
