<?php

namespace App\Filament\Tenant\Resources\Products\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Категория')
                    ->options(fn () => Category::query()
                        ->where('tenant_id', tenant()?->getTenantKey())
                        ->orderBy('sort_order')
                        ->pluck('name', 'id'))
                    ->searchable(),
                TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')
                    ->required(),
                Textarea::make('description')
                    ->label('Описание')
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->label('Цена')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->suffix('₸'),
                TextInput::make('old_price')
                    ->label('Старая цена')
                    ->numeric()
                    ->suffix('₸'),
                TextInput::make('stock_qty')
                    ->label('Остаток')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->helperText('0 — не ограничивать продажи (демо и новые товары). Число > 0 включает учёт остатка на витрине (кроме демо-магазинов).'),
                TextInput::make('low_stock_threshold')
                    ->label('Порог остатка')
                    ->required()
                    ->numeric()
                    ->default(5),
                TextInput::make('image_url')
                    ->label('URL изображения (Cloudinary)')
                    ->url()
                    ->helperText('Или загрузите файл ниже — он будет отправлен в Cloudinary.'),
                FileUpload::make('image_upload')
                    ->label('Загрузить изображение')
                    ->image()
                    ->disk('local')
                    ->directory('tmp/products')
                    ->visibility('private')
                    ->maxSize(5120),
                FileUpload::make('gallery_upload')
                    ->label('Дополнительные фото')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->disk('local')
                    ->directory('tmp/products')
                    ->visibility('private')
                    ->maxSize(5120)
                    ->helperText('Несколько фото — на витрине можно листать свайпом.'),
                Toggle::make('is_active')
                    ->label('Активен')
                    ->default(true)
                    ->required(),
                TextInput::make('sort_order')
                    ->label('Сортировка')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
