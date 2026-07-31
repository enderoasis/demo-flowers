<?php

namespace App\Filament\MissionControl\Resources\Leads\Tables;

use App\Models\Lead;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LeadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('shop_name')->label('Магазин')->searchable(),
                TextColumn::make('city')->label('Город')->searchable(),
                TextColumn::make('phone')->label('Телефон')->searchable(),
                TextColumn::make('status')->label('Статус')->badge(),
                TextColumn::make('tenant.name')->label('Тенант'),
                TextColumn::make('demo_url')->label('Demo')->limit(30)->toggleable(),
                TextColumn::make('last_contact_at')->label('Контакт')->dateTime()->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                EditAction::make(),
                Action::make('markDemoSent')
                    ->label('Демо отправлено')
                    ->icon('heroicon-o-paper-airplane')
                    ->action(function (Lead $record): void {
                        $record->update([
                            'status' => 'demo_sent',
                            'demo_sent_at' => now(),
                            'last_contact_at' => now(),
                        ]);

                        if ($record->tenant && ! $record->tenant->demo_expires_at) {
                            $record->tenant->update([
                                'demo_expires_at' => now()->addDays(14),
                            ]);
                        }

                        Notification::make()->title('Демо отмечено')->success()->send();
                    }),
                Action::make('extendDemo')
                    ->label('+7 дней демо')
                    ->icon('heroicon-o-clock')
                    ->visible(fn (Lead $record): bool => (bool) $record->tenant_id)
                    ->action(function (Lead $record): void {
                        $tenant = $record->tenant;
                        if (! $tenant) {
                            Notification::make()->title('Сначала привяжите тенант')->danger()->send();

                            return;
                        }

                        $currentExpiry = $tenant->demo_expires_at;
                        $from = $currentExpiry && $currentExpiry->isFuture() ? $currentExpiry : now();

                        $tenant->update([
                            'demo_expires_at' => $from->copy()->addDays(7),
                            'status' => 'demo',
                        ]);

                        Notification::make()->title('Демо продлено на 7 дней')->success()->send();
                    }),
                Action::make('linkTenant')
                    ->label('Привязать тенант')
                    ->icon('heroicon-o-link')
                    ->form([
                        Select::make('tenant_id')
                            ->label('Тенант')
                            ->options(fn () => \App\Models\Tenant::query()->orderBy('name')->pluck('name', 'id'))
                            ->searchable()
                            ->required(),
                    ])
                    ->action(function (Lead $record, array $data): void {
                        $tenant = \App\Models\Tenant::findOrFail($data['tenant_id']);

                        $record->update([
                            'tenant_id' => $tenant->id,
                            'demo_url' => $tenant->demo_url,
                        ]);

                        $tenant->update([
                            'lead_id' => $record->id,
                            'demo_expires_at' => $tenant->demo_expires_at ?: now()->addDays(14),
                        ]);

                        Notification::make()->title("Привязан к {$tenant->slug}")->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
