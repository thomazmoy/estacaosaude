<?php

declare(strict_types=1);

namespace App\Filament\Support;

use App\Models\MedicalSpecialty;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SpecialtySelect
{
    public static function make(string $name = 'specialty', bool $required = true): Select
    {
        $select = Select::make($name)
            ->label('Área / Especialidade')
            ->placeholder('Selecione ou cadastre uma área / especialidade...')
            ->helperText('Selecione uma opção existente ou clique no botão "+" para cadastrar uma nova.')
            ->searchable()
            ->preload()
            ->options(function (?Model $record) use ($name): array {
                $options = MedicalSpecialty::query()
                    ->orderBy('name')
                    ->pluck('name', 'name')
                    ->toArray();

                $currentValue = $record ? $record->getAttribute($name) : null;
                if (filled($currentValue) && ! isset($options[$currentValue])) {
                    $options[$currentValue] = (string) $currentValue;
                    asort($options);
                }

                return $options;
            })
            ->createOptionForm([
                TextInput::make('name')
                    ->label('Nome da Área / Especialidade')
                    ->placeholder('Ex: Cardiologia, Fisioterapia, Análises Clínicas, Check-up...')
                    ->required()
                    ->maxLength(100),
            ])
            ->createOptionUsing(function (array $data): string {
                $name = trim((string) $data['name']);
                $specialty = MedicalSpecialty::firstOrCreate(
                    ['name' => $name],
                    ['slug' => Str::slug($name)]
                );

                return $specialty->name;
            });

        if ($required) {
            $select->required();
        }

        return $select;
    }
}
