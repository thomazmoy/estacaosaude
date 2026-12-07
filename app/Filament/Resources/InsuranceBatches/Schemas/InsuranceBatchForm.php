<?php

declare(strict_types=1);

namespace App\Filament\Resources\InsuranceBatches\Schemas;

use App\Enums\ReceivableStatus;
use App\Models\ClinicUnit;
use App\Models\Convenio;
use App\Models\Receivable;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class InsuranceBatchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('InsuranceBatchTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Identificação do Lote')
                            ->icon(Heroicon::OutlinedClipboardDocumentCheck)
                            ->schema([
                                Grid::make(3)->schema([
                                    Select::make('clinic_unit_id')
                                        ->label('Unidade da Clínica')
                                        ->options(ClinicUnit::where('is_active', true)->pluck('name', 'id'))
                                        ->default(fn () => auth()->user() ? auth()->user()->clinic_unit_id : ClinicUnit::where('is_headquarters', true)->value('id'))
                                        ->disabled(fn () => ! (auth()->user()?->isSuperAdmin() ?? false))
                                        ->dehydrated()
                                        ->live()
                                        ->required(),

                                    Select::make('convenio_id')
                                        ->label('Operadora de Convênio')
                                        ->options(Convenio::where('is_active', true)->pluck('name', 'id'))
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->live(),

                                    TextInput::make('competence')
                                        ->label('Competência (AAAA-MM)')
                                        ->placeholder('2026-11')
                                        ->default(fn () => now()->format('Y-m'))
                                        ->regex('/^\d{4}-\d{2}$/')
                                        ->required()
                                        ->helperText('Ano e mês de referência da fatura.'),
                                ]),
                            ]),

                        Tab::make('Guias & Títulos a Faturar')
                            ->icon(Heroicon::OutlinedDocumentDuplicate)
                            ->schema([
                                Select::make('receivable_ids')
                                    ->label('Selecione os Atendimentos / Títulos do Lote')
                                    ->multiple()
                                    ->searchable()
                                    ->options(function (callable $get): array {
                                        $unitId = $get('clinic_unit_id');
                                        $convenioId = $get('convenio_id');

                                        if (! $convenioId) {
                                            return [];
                                        }

                                        return Receivable::query()
                                            ->when($unitId, fn (Builder $q) => $q->where('clinic_unit_id', $unitId))
                                            ->where('convenio_id', $convenioId)
                                            ->whereNull('insurance_batch_id')
                                            ->whereIn('status', [ReceivableStatus::Open, ReceivableStatus::Partial])
                                            ->orderBy('due_date')
                                            ->get()
                                            ->mapWithKeys(function (Receivable $r): array {
                                                $date = $r->due_date->format('d/m/Y');
                                                $desc = $r->description;
                                                $balance = $r->balance_cents->format();

                                                return [$r->id => "{$date} - {$desc} ({$balance})"];
                                            })
                                            ->all();
                                    })
                                    ->helperText('Apenas títulos com saldo em aberto deste convênio que ainda não pertencem a outro lote.')
                                    ->required()
                                    ->columnSpanFull(),

                                Textarea::make('notes')
                                    ->label('Observações do Lote')
                                    ->placeholder('Número do protocolo do portal do convênio ou notas de envio...')
                                    ->rows(3)
                                    ->columnSpanFull()
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }
}
