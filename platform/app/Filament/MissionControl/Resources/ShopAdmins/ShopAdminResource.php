<?php

namespace App\Filament\MissionControl\Resources\ShopAdmins;

use App\Filament\MissionControl\Resources\ShopAdmins\Pages\CreateShopAdmin;
use App\Filament\MissionControl\Resources\ShopAdmins\Pages\EditShopAdmin;
use App\Filament\MissionControl\Resources\ShopAdmins\Pages\ListShopAdmins;
use App\Filament\Shared\Schemas\ShopAdminUserForm;
use App\Filament\Shared\Tables\ShopAdminsTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ShopAdminResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserPlus;

    protected static ?string $navigationLabel = 'Админы магазинов';

    protected static ?string $modelLabel = 'админ магазина';

    protected static ?string $pluralModelLabel = 'админы магазинов';

    protected static ?int $navigationSort = 6;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('role', 'tenant_admin');
    }

    public static function form(Schema $schema): Schema
    {
        return ShopAdminUserForm::configure($schema, includeTenantSelect: true);
    }

    public static function table(Table $table): Table
    {
        return ShopAdminsTable::configure($table, showTenantColumn: true);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListShopAdmins::route('/'),
            'create' => CreateShopAdmin::route('/create'),
            'edit' => EditShopAdmin::route('/{record}/edit'),
        ];
    }
}
