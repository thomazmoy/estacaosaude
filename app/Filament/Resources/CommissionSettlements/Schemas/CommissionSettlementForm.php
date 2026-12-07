<?php

declare(strict_types=1);

namespace App\Filament\Resources\CommissionSettlements\Schemas;

use App\Models\ClinicUnit;
use App\Models\Professional;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CommissionSettlementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('CommissionSettlementTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Parâmetros do Fechamento')
                            ->icon(Heroicon::OutlinedScale)
                            ->schema([
                                Grid::make(2)->schema([
                                    Select::make('clinic_unit_id')
                                        ->label('Unidade da Clínica')
                                        ->options(ClinicUnit::where('is_active', true)->pluck('name', 'id'))
                                        ->default(fn () => auth()->user() ? auth()->user()->clinic_unit_id : ClinicUnit::where('is_headquarters', true)->value('id'))
                                        ->disabled(fn () => ! (auth()->user()?->isSuperAdmin() ?? false))
                                        ->dehydrated()
                                        ->required(),

                                    Select::make('professional_id')
                                        ->label('Profissional para Apuração')
                                        ->options(
                                            Professional::with('teamMember')
                                                ->get()
                                                ->mapWithKeys(fn (Professional $p) => [$p->id => $p->teamMember->name ?? "Profissional #{$p->id}"])
                                        )
                                        ->searchable()
                                        ->preload()
                                        ->required(),
                                ]),

                                Grid::make(2)->schema([
                                    DatePicker::make('start_date')
                                        ->label('Data Inicial do Período')
                                        ->default(fn () => now()->startOfMonth()->toDateString())
                                        ->required(),

                                    DatePicker::make('end_date')
                                        ->label('Data Final do Período')
                                        ->default(fn () => now()->toDateString())
                                        ->required(),
                                ]),

                                Textarea::make('notes')
                                    ->label('Observações do Fechamento')
                                    ->placeholder('Ex: Fechamento quinzenal referente à primeira quinzena...')
                                    ->rows(3)
                                    ->columnSpanFull()
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }
}
