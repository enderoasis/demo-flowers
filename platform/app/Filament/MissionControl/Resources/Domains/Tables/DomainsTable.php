<?php

namespace App\Filament\MissionControl\Resources\Domains\Tables;

use App\Models\Domain;
use App\Services\Domains\PsKzDomainService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DomainsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tenant.name')->label('Тенант')->searchable(),
                TextColumn::make('domain')->label('Домен')->searchable(),
                TextColumn::make('ownership_model')->label('Владение'),
                TextColumn::make('status')->label('DNS')->badge(),
                TextColumn::make('transfer_status')->label('Передача'),
                TextColumn::make('expected_ip')->label('Expected IP')->toggleable(),
                TextColumn::make('resolved_ip')->label('Resolved IP')->toggleable(),
                TextColumn::make('dns_verified_at')->label('Verified')->dateTime()->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                EditAction::make(),
                Action::make('verifyDns')
                    ->label('Проверить DNS')
                    ->icon('heroicon-o-shield-check')
                    ->action(function (Domain $record): void {
                        $expectedIp = $record->expected_ip ?: env('APP_SERVER_IP', '');

                        if (blank($expectedIp)) {
                            Notification::make()
                                ->title('Укажите APP_SERVER_IP в .env')
                                ->danger()
                                ->send();

                            return;
                        }

                        $result = app(PsKzDomainService::class)->verifyDomainDns($record->domain, $expectedIp);

                        $record->update([
                            'resolved_ip' => $result['resolved_ip'],
                            'status' => $result['is_valid'] ? 'verified' : 'pending',
                            'dns_verified_at' => $result['is_valid'] ? now() : null,
                            'last_checked_at' => now(),
                        ]);

                        $notification = Notification::make()
                            ->title($result['is_valid']
                                ? "Домен {$record->domain} подтвержден"
                                : "DNS пока неверный: {$result['resolved_ip']}");

                        if ($result['is_valid']) {
                            $notification->success()->send();
                        } else {
                            $notification->warning()->send();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
