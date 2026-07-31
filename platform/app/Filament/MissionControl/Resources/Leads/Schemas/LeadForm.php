<?php

namespace App\Filament\MissionControl\Resources\Leads\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('shop_name')->label('Магазин')->required(),
                TextInput::make('city')->label('Город')->required(),
                TextInput::make('phone')->label('Телефон')->tel(),
                TextInput::make('whatsapp')->label('WhatsApp'),
                TextInput::make('instagram')->label('Instagram'),
                TextInput::make('source')->label('Источник'),
                Select::make('status')
                    ->label('Статус')
                    ->options([
                        'new' => 'Новый',
                        'researched' => 'Исследован',
                        'demo_sent' => 'Демо отправлено',
                        'negotiation' => 'Переговоры',
                        'won' => 'Выигран',
                        'lost' => 'Потерян',
                    ])
                    ->required()
                    ->default('new'),
                TextInput::make('demo_url')->label('Demo URL')->url(),
                DateTimePicker::make('demo_sent_at')->label('Демо отправлено'),
                DateTimePicker::make('last_contact_at')->label('Последний контакт'),
                Textarea::make('notes')->label('Заметки')->columnSpanFull(),
                Select::make('tenant_id')
                    ->label('Тенант')
                    ->relationship('tenant', 'name')
                    ->searchable()
                    ->preload(),
            ]);
    }
}
