<?php

declare(strict_types=1);

namespace App\Filament\Resources\Clients\Tables;

use App\Models\Client;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ClientsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name', 'asc')
            ->columns([
                TextColumn::make('name')
                    ->label('Paciente / Cliente')
                    ->description(fn (Client $record): string => $record->formatted_cpf ? "CPF: {$record->formatted_cpf}" : 'CPF não informado')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone')
                    ->label('WhatsApp / Contato')
                    ->formatStateUsing(fn (Client $record): string => $record->formatted_phone)
                    ->description(fn (Client $record): ?string => $record->email)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('birth_date')
                    ->label('Nascimento / Idade')
                    ->date('d/m/Y')
                    ->description(fn (Client $record): ?string => $record->age !== null ? "{$record->age} anos" : null)
                    ->sortable()
                    ->placeholder('—'),

                TextColumn::make('appointments_count')
                    ->counts('appointments')
                    ->label('Agendamentos')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('blood_type')
                    ->label('Tipo Sanguíneo')
                    ->badge()
                    ->color('danger')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('is_active')
                    ->label('Ativo')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Cadastrado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('is_active')
                    ->label('Status do Cadastro')
                    ->options([
                        '1' => 'Apenas Ativos',
                        '0' => 'Apenas Inativos',
                    ]),

                SelectFilter::make('gender')
                    ->label('Gênero')
                    ->options([
                        'female' => 'Feminino',
                        'male' => 'Masculino',
                        'other' => 'Outro',
                    ]),

                SelectFilter::make('blood_type')
                    ->label('Tipo Sanguíneo')
                    ->options([
                        'A+' => 'A+',
                        'A-' => 'A-',
                        'B+' => 'B+',
                        'B-' => 'B-',
                        'AB+' => 'AB+',
                        'AB-' => 'AB-',
                        'O+' => 'O+',
                        'O-' => 'O-',
                    ]),
            ])
            ->recordActions([
                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon(Heroicon::OutlinedChatBubbleLeftEllipsis)
                    ->color('success')
                    ->visible(fn (Client $record): bool => filled($record->whatsapp_url))
                    ->url(fn (Client $record): ?string => $record->whatsapp_url)
                    ->openUrlInNewTab(),

                Action::make('new_appointment')
                    ->label('Agendar')
                    ->icon(Heroicon::OutlinedCalendar)
                    ->color('primary')
                    ->url(fn (Client $record): string => route('filament.admin.resources.appointments.create', ['client_id' => $record->id])),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
