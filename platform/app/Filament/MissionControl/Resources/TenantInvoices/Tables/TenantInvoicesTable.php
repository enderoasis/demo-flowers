<?php

namespace App\Filament\MissionControl\Resources\TenantInvoices\Tables;

use App\Models\TenantInvoice;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TenantInvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('tenant.name')->label('Тенант')->searchable(),
                TextColumn::make('amount_kzt')->label('Сумма')->numeric()->suffix(' ₸')->sortable(),
                TextColumn::make('status')->label('Статус')->badge(),
                TextColumn::make('period_from')->label('С')->date(),
                TextColumn::make('period_to')->label('По')->date(),
                TextColumn::make('due_date')->label('Оплата до')->date()->sortable(),
                TextColumn::make('reminders_count')->label('Напоминания')->numeric(),
                TextColumn::make('paid_at')->label('Оплачен')->dateTime()->toggleable(),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                EditAction::make(),
                Action::make('markPaid')
                    ->label('Оплачен')
                    ->icon('heroicon-o-banknotes')
                    ->form([
                        TextInput::make('kaspi_reference')->label('Kaspi reference'),
                        TextInput::make('payment_comment')->label('Комментарий'),
                    ])
                    ->action(function (TenantInvoice $record, array $data): void {
                        $record->update([
                            'status' => 'paid',
                            'paid_at' => now(),
                            'kaspi_reference' => $data['kaspi_reference'] ?? $record->kaspi_reference,
                            'payment_comment' => $data['payment_comment'] ?? $record->payment_comment,
                        ]);
                        $record->tenant?->update(['status' => 'active']);

                        Notification::make()->title("Счет #{$record->id} оплачен")->success()->send();
                    }),
                Action::make('markOverdue')
                    ->label('Просрочен')
                    ->color('danger')
                    ->action(function (TenantInvoice $record): void {
                        $record->update([
                            'status' => 'overdue',
                            'overdue_marked_at' => now(),
                        ]);
                        Notification::make()->title("Счет #{$record->id} просрочен")->warning()->send();
                    }),
                Action::make('sendReminder')
                    ->label('Напоминание')
                    ->visible(fn (TenantInvoice $record): bool => $record->status === 'issued')
                    ->action(function (TenantInvoice $record): void {
                        $record->update([
                            'reminders_count' => (int) $record->reminders_count + 1,
                            'last_reminder_at' => now(),
                            'payment_comment' => trim((string) ($record->payment_comment ?: '') . ' [manual reminder ' . now()->format('Y-m-d H:i') . ']'),
                        ]);
                        Notification::make()->title("Напоминание #{$record->id}")->success()->send();
                    }),
                Action::make('suspendTenant')
                    ->label('Приостановить')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (TenantInvoice $record): void {
                        $record->tenant?->update(['status' => 'suspended']);
                        $record->update(['suspended_at' => now()]);
                        Notification::make()->title('Тенант приостановлен')->warning()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
