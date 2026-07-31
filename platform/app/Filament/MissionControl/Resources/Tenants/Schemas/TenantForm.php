<?php

namespace App\Filament\MissionControl\Resources\Tenants\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TenantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Название')->required(),
                TextInput::make('slug')->label('Slug')->required(),
                TextInput::make('city')->label('Город')->required(),
                TextInput::make('phone')->label('Телефон')->tel()->required(),
                Select::make('status')
                    ->label('Статус')
                    ->options([
                        'demo' => 'Demo',
                        'active' => 'Active',
                        'suspended' => 'Suspended',
                    ])
                    ->required()
                    ->default('demo'),
                TextInput::make('demo_url')->label('Demo URL')->url(),
                DateTimePicker::make('demo_expires_at')->label('Демо истекает'),
                Select::make('lead_id')
                    ->label('Лид')
                    ->relationship('lead', 'shop_name')
                    ->searchable()
                    ->preload(),
                TextInput::make('metadata_path')->label('Metadata path'),
            ]);
    }
}
