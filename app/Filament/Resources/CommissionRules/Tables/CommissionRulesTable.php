<?php

declare(strict_types=1);

namespace App\Filament\Resources\CommissionRules\Tables;

use App\Enums\CommissionCalculationType;
use App\Models\CommissionRule;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CommissionRulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->emptyStateHeading('Nenhuma Regra de Comissão Cadastrada')
            ->emptyStateDescription('Cadastre as regras de comissão e repasse para médicos e profissionais de saúde.')
            ->emptyStateIcon(Heroicon::OutlinedCalculator)
            ->columns([
                TextColumn::make('professional.teamMember.name')
                    ->label('Profissional da Saúde')
                    ->description(function (CommissionRule $record): ?string {
                        $prof = $record->professional;
                        if (! $prof) {
                            return null;
                        }
                        $details = array_filter([$prof->crm ? "CRM: {$prof->crm}" : null, $prof->specialty]);

                        return ! empty($details) ? implode(' • ', $details) : null;
                    })
                    ->weight('bold')
                    ->icon(Heroicon::OutlinedUser)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('procedure_type')
                    ->label('Procedimento / Especialidade')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'consultation' => 'Consulta Médica',
                        'exam' => 'Exame e Diagnóstico',
                        'combo' => 'Combo / Check-up',
                        'therapy' => 'Terapia',
                        'dentistry' => 'Odontologia',
                        default => 'Todos os Procedimentos',
                    })
                    ->description(fn (CommissionRule $record): ?string => $record->procedure_id ? ($record->getProcedureModel()?->getAttribute('title') ?? "Item #{$record->procedure_id}") : 'Todos do tipo selecionado')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'consultation' => 'sky',
                        'exam' => 'emerald',
                        'combo' => 'purple',
                        'therapy' => 'amber',
                        'dentistry' => 'rose',
                        default => 'gray',
                    }),

                TextColumn::make('convenio.name')
                    ->label('Convênio')
                    ->badge()
                    ->color(fn ($state): string => $state ? 'info' : 'gray')
                    ->placeholder('Particular / Todos')
                    ->searchable(),

                TextColumn::make('calculation_type')
                    ->label('Cálculo')
                    ->badge()
                    ->color(fn (CommissionCalculationType $state): string => match ($state) {
                        CommissionCalculationType::Percentage => 'primary',
                        CommissionCalculationType::FixedAmount => 'warning',
                    }),

                TextColumn::make('value')
                    ->label('Repasse')
                    ->getStateUsing(function (CommissionRule $record): string {
                        if ($record->calculation_type === CommissionCalculationType::Percentage) {
                            return number_format((float) ($record->percentage ?? 0), 2, ',', '.').'%';
                        }

                        return $record->fixed_amount_cents ? $record->fixed_amount_cents->format() : 'R$ 0,00';
                    })
                    ->weight('black')
                    ->color('success'),

                IconColumn::make('deduct_payment_fees')
                    ->label('Deduz Taxas')
                    ->boolean()
                    ->trueIcon(Heroicon::OutlinedCheckCircle)
                    ->falseIcon(Heroicon::OutlinedXCircle)
                    ->trueColor('success')
                    ->falseColor('gray'),

                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon(Heroicon::OutlinedCheckCircle)
                    ->falseIcon(Heroicon::OutlinedXCircle)
                    ->trueColor('success')
                    ->falseColor('danger'),
            ])
            ->filters([
                SelectFilter::make('professional_id')
                    ->label('Filtrar Profissional')
                    ->relationship('professional.teamMember', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('convenio_id')
                    ->label('Filtrar Convênio')
                    ->relationship('convenio', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('calculation_type')
                    ->label('Tipo de Cálculo')
                    ->options([
                        CommissionCalculationType::Percentage->value => CommissionCalculationType::Percentage->getLabel(),
                        CommissionCalculationType::FixedAmount->value => CommissionCalculationType::FixedAmount->getLabel(),
                    ]),

                TernaryFilter::make('is_active')
                    ->label('Situação')
                    ->trueLabel('Apenas Ativas')
                    ->falseLabel('Apenas Inativas'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
