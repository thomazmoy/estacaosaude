<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\BenefitLeadStatus;
use App\Models\BenefitCardLead;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestBenefitCardLeadsWidget extends TableWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Leads Recentes do Cartão de Benefícios')
            ->extraAttributes([
                'class' => 'fi-compact-dashboard-table',
            ])
            ->query(
                BenefitCardLead::query()
                    ->with('plan')
                    ->latest('id')
                    ->limit(5)
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('name')
                    ->label('Nome do Interessado')
                    ->weight('bold'),

                TextColumn::make('phone')
                    ->label('Telefone / WhatsApp'),

                TextColumn::make('email')
                    ->label('E-mail')
                    ->placeholder('Não informado'),

                TextColumn::make('plan.title')
                    ->label('Plano de Interesse')
                    ->badge()
                    ->placeholder('Interesse Geral'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),

                TextColumn::make('created_at')
                    ->label('Recebido em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->actions([
                Action::make('mark_contacted')
                    ->label('Marcar Contato')
                    ->icon(Heroicon::OutlinedPhone)
                    ->color('info')
                    ->visible(fn (BenefitCardLead $record): bool => $record->status === BenefitLeadStatus::New)
                    ->action(function (BenefitCardLead $record): void {
                        $record->update(['status' => BenefitLeadStatus::Contacted]);
                        Notification::make()
                            ->title('Status atualizado para Em Contato!')
                            ->success()
                            ->send();
                    }),

                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon(Heroicon::OutlinedChatBubbleLeft)
                    ->color('success')
                    ->url(function (BenefitCardLead $record): string {
                        $cleanPhone = preg_replace('/\D/', '', (string) $record->phone);

                        return "https://wa.me/55{$cleanPhone}";
                    })
                    ->openUrlInNewTab(),

                Action::make('view')
                    ->label('Ver')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->url(fn (BenefitCardLead $record): string => "/admin/benefit-card-leads/{$record->id}/edit"),
            ]);
    }
}
