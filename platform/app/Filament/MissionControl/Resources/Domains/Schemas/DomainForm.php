<?php

namespace App\Filament\MissionControl\Resources\Domains\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DomainForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('tenant_id')
                    ->label('Тенант')
                    ->relationship('tenant', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('domain')
                    ->label('Домен')
                    ->required()
                    ->dehydrateStateUsing(fn ($state) => strtolower(trim((string) $state))),
                Select::make('type')
                    ->label('Тип')
                    ->options([
                        'custom' => 'Custom',
                        'subdomain' => 'Subdomain',
                    ])
                    ->required()
                    ->default('custom'),
                Select::make('ownership_model')
                    ->label('Владение')
                    ->options([
                        'client_owned' => 'Клиентский',
                        'platform_managed' => 'Платформа (ps.kz)',
                    ])
                    ->required()
                    ->default('client_owned')
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set): void {
                        $set('registrar', $state === 'platform_managed' ? 'ps.kz' : null);
                        $set('transfer_status', $state === 'platform_managed' ? 'pending' : 'na');
                    }),
                TextInput::make('registrar')->label('Регистратор'),
                TextInput::make('registrar_order_ref')->label('Order ref'),
                Select::make('status')
                    ->label('Статус DNS')
                    ->options([
                        'pending' => 'Pending',
                        'verified' => 'Verified',
                    ])
                    ->required()
                    ->default('pending'),
                Select::make('transfer_status')
                    ->label('Передача')
                    ->options([
                        'na' => 'N/A',
                        'pending' => 'Pending',
                        'in_progress' => 'In progress',
                        'completed' => 'Completed',
                    ])
                    ->required()
                    ->default('na'),
                Textarea::make('transfer_notes')->label('Заметки по передаче')->columnSpanFull(),
                TextInput::make('expected_ip')
                    ->label('Ожидаемый IP')
                    ->default(fn () => env('APP_SERVER_IP', '')),
                TextInput::make('resolved_ip')->label('Resolved IP')->disabled(),
            ]);
    }
}
