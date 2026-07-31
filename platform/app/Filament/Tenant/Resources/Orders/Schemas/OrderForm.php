<?php

namespace App\Filament\Tenant\Resources\Orders\Schemas;

use App\Models\Product;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->label('Товар')
                    ->options(fn () => Product::query()
                        ->where('tenant_id', tenant()?->getTenantKey())
                        ->pluck('name', 'id'))
                    ->searchable(),
                Select::make('status')
                    ->label('Статус')
                    ->options([
                        'new' => 'Новый',
                        'confirmed' => 'Подтвержден',
                        'in_progress' => 'В работе',
                        'done' => 'Выполнен',
                        'cancelled' => 'Отменен',
                    ])
                    ->required(),
                TextInput::make('customer_name')->label('Клиент')->required(),
                TextInput::make('customer_phone')->label('Телефон')->tel()->required(),
                TextInput::make('delivery_method')->label('Доставка'),
                TextInput::make('payment_method')->label('Оплата'),
                TextInput::make('delivery_address')->label('Адрес'),
                TextInput::make('coupon_code')->label('Купон'),
                TextInput::make('quantity')->label('Кол-во')->numeric()->required(),
                TextInput::make('final_total')->label('Итого')->numeric()->suffix('₸')->required(),
                Textarea::make('notes')->label('Комментарий')->columnSpanFull(),
            ]);
    }
}
