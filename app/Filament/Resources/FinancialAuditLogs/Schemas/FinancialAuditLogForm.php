<?php

declare(strict_types=1);

namespace App\Filament\Resources\FinancialAuditLogs\Schemas;

use App\Models\FinancialAuditLog;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class FinancialAuditLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('FinancialAuditLogTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Informações do Evento')
                            ->icon(Heroicon::OutlinedShieldCheck)
                            ->schema([
                                Grid::make(3)->schema([
                                    TextInput::make('event')
                                        ->label('Evento Auditado')
                                        ->disabled(),

                                    TextInput::make('created_at_formatted')
                                        ->label('Data / Hora do Registro')
                                        ->formatStateUsing(fn ($state, ?FinancialAuditLog $record): string => $record?->created_at ? $record->created_at->format('d/m/Y H:i:s') : '—')
                                        ->disabled(),

                                    TextInput::make('unit_display')
                                        ->label('Unidade da Clínica')
                                        ->formatStateUsing(fn ($state, ?FinancialAuditLog $record): string => $record?->clinicUnit->name ?? 'Geral')
                                        ->disabled(),
                                ]),

                                Grid::make(2)->schema([
                                    TextInput::make('user_display')
                                        ->label('Operador Responsável')
                                        ->formatStateUsing(fn ($state, ?FinancialAuditLog $record): string => $record?->user->name ?? 'Sistema / Rotina Agendada')
                                        ->disabled(),

                                    TextInput::make('ip_hash')
                                        ->label('Hash SHA-256 de Origem (LGPD)')
                                        ->placeholder('Execução interna / console')
                                        ->disabled(),
                                ]),

                                TextInput::make('description')
                                    ->label('Descrição da Operação')
                                    ->columnSpanFull()
                                    ->disabled(),
                            ]),

                        Tab::make('Rastreabilidade (Antes & Depois)')
                            ->icon(Heroicon::OutlinedCodeBracketSquare)
                            ->schema([
                                Grid::make(2)->schema([
                                    Textarea::make('before_json')
                                        ->label('Estado Anterior (Antes)')
                                        ->rows(10)
                                        ->formatStateUsing(fn ($state, ?FinancialAuditLog $record): string => $record?->before_state ? (string) json_encode($record->before_state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '—')
                                        ->disabled(),

                                    Textarea::make('after_json')
                                        ->label('Estado Posterior (Depois)')
                                        ->rows(10)
                                        ->formatStateUsing(fn ($state, ?FinancialAuditLog $record): string => $record?->after_state ? (string) json_encode($record->after_state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '—')
                                        ->disabled(),
                                ]),
                            ]),
                    ]),
            ]);
    }
}
