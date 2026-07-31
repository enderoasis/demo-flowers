<?php

namespace App\Filament\MissionControl\Resources\Tenants\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TenantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('name')->label('Название')->searchable(),
                TextColumn::make('slug')->label('Slug')->searchable(),
                TextColumn::make('city')->label('Город')->searchable(),
                TextColumn::make('status')->label('Статус')->badge(),
                TextColumn::make('demo_url')->label('Demo')->limit(40)->toggleable(),
                TextColumn::make('demo_expires_at')->label('Демо до')->dateTime()->sortable(),
                TextColumn::make('lead.shop_name')->label('Лид'),
                TextColumn::make('created_at')->label('Создан')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
