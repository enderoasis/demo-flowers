<?php

namespace App\Filament\Shared\Schemas;

use App\Models\Tenant;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ShopAdminUserForm
{
    public static function configure(Schema $schema, bool $includeTenantSelect = true): Schema
    {
        $components = [];

        if ($includeTenantSelect) {
            $components[] = Select::make('tenant_id')
                ->label('Магазин')
                ->options(fn () => Tenant::query()->orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->preload()
                ->required();
        }

        $components[] = TextInput::make('name')
            ->label('Имя')
            ->required()
            ->maxLength(120);

        $components[] = TextInput::make('email')
            ->label('Email')
            ->email()
            ->required()
            ->maxLength(255)
            ->unique(
                table: 'users',
                column: 'email',
                ignoreRecord: true,
            );

        $components[] = TextInput::make('password')
            ->label('Пароль')
            ->password()
            ->revealable()
            ->required(fn ($livewire): bool => $livewire instanceof CreateRecord)
            ->dehydrated(fn (?string $state): bool => filled($state))
            ->default(fn ($livewire): ?string => $livewire instanceof CreateRecord
                ? Str::password(12, symbols: false)
                : null)
            ->helperText(fn ($livewire): string => $livewire instanceof CreateRecord
                ? 'Пароль показывается в уведомлении после сохранения. Передайте его клиенту.'
                : 'Оставьте пустым, чтобы не менять пароль. Новый пароль снова появится в уведомлении.');

        return $schema->components($components);
    }
}
