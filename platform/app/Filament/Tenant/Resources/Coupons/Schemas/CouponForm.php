<?php

namespace App\Filament\Tenant\Resources\Coupons\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Код')
                    ->required()
                    ->dehydrateStateUsing(fn ($state) => mb_strtoupper(trim((string) $state))),
                Select::make('discount_type')
                    ->label('Тип скидки')
                    ->options([
                        'percent' => 'Процент',
                        'fixed' => 'Фиксированная',
                    ])
                    ->required()
                    ->default('percent'),
                TextInput::make('discount_value')
                    ->label('Значение')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('usage_limit')
                    ->label('Лимит использований')
                    ->numeric(),
                TextInput::make('used_count')
                    ->label('Использовано')
                    ->numeric()
                    ->default(0)
                    ->disabledOn('create'),
                DateTimePicker::make('expires_at')->label('Истекает'),
                Toggle::make('is_active')->label('Активен')->default(true)->required(),
            ]);
    }
}
