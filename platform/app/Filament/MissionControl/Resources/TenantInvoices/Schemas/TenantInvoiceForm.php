<?php

namespace App\Filament\MissionControl\Resources\TenantInvoices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TenantInvoiceForm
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
                DatePicker::make('period_from')->label('Период с')->required(),
                DatePicker::make('period_to')->label('Период по')->required(),
                TextInput::make('amount_kzt')
                    ->label('Сумма')
                    ->required()
                    ->numeric()
                    ->suffix('₸')
                    ->default(fn () => config('billing.default_monthly_amount_kzt', 30000)),
                Select::make('status')
                    ->label('Статус')
                    ->options([
                        'issued' => 'Issued',
                        'paid' => 'Paid',
                        'overdue' => 'Overdue',
                    ])
                    ->required()
                    ->default('issued'),
                DatePicker::make('due_date')->label('Срок оплаты'),
                TextInput::make('kaspi_reference')->label('Kaspi reference'),
                Textarea::make('payment_comment')->label('Комментарий')->columnSpanFull(),
            ]);
    }
}
