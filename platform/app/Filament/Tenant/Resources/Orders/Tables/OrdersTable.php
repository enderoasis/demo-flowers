<?php

namespace App\Filament\Tenant\Resources\Orders\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('customer_name')->label('Клиент')->searchable(),
                TextColumn::make('customer_phone')->label('Телефон')->searchable(),
                TextColumn::make('product.name')->label('Товар'),
                TextColumn::make('status')->label('Статус')->badge(),
                TextColumn::make('final_total')->label('Итого')->money('KZT')->sortable(),
                TextColumn::make('ordered_at')->label('Дата')->dateTime()->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
