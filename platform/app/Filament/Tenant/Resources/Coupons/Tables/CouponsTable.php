<?php

namespace App\Filament\Tenant\Resources\Coupons\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CouponsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Код')->searchable(),
                TextColumn::make('discount_type')->label('Тип'),
                TextColumn::make('discount_value')->label('Значение')->numeric(),
                TextColumn::make('used_count')->label('Использовано')->numeric(),
                TextColumn::make('expires_at')->label('Истекает')->dateTime(),
                IconColumn::make('is_active')->label('Активен')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
