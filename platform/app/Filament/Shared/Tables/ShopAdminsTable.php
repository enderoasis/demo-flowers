<?php

namespace App\Filament\Shared\Tables;

use App\Filament\Shared\Concerns\IssuesShopAdminCredentials;
use App\Filament\Shared\Support\ShopAdminLoginUrl;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ShopAdminsTable
{
    public static function configure(Table $table, bool $showTenantColumn = true): Table
    {
        $columns = [];

        if ($showTenantColumn) {
            $columns[] = TextColumn::make('tenant.name')
                ->label('Магазин')
                ->searchable()
                ->sortable();
        }

        $columns[] = TextColumn::make('name')->label('Имя')->searchable()->sortable();
        $columns[] = TextColumn::make('email')->label('Email')->searchable()->sortable();
        $columns[] = TextColumn::make('created_at')->label('Создан')->dateTime()->sortable()->toggleable();

        return $table
            ->columns($columns)
            ->defaultSort('id', 'desc')
            ->recordActions([
                EditAction::make(),
                Action::make('regeneratePassword')
                    ->label('Новый пароль')
                    ->icon('heroicon-o-key')
                    ->requiresConfirmation()
                    ->modalHeading('Сгенерировать новый пароль?')
                    ->modalDescription('Текущий пароль перестанет работать. Новый пароль появится в уведомлении.')
                    ->action(fn (User $record) => IssuesShopAdminCredentials::regeneratePasswordAndNotify($record)),
                Action::make('loginUrl')
                    ->label('URL входа')
                    ->icon('heroicon-o-link')
                    ->action(function (User $record): void {
                        $record->loadMissing('tenant');
                        $loginUrl = ShopAdminLoginUrl::forTenant($record->tenant);

                        \Filament\Notifications\Notification::make()
                            ->title('Админка магазина')
                            ->body($loginUrl)
                            ->info()
                            ->persistent()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
