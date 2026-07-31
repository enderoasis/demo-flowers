<?php

namespace App\Filament\Tenant\Resources\ShopUsers;

use App\Filament\Concerns\ScopesToCurrentTenant;
use App\Filament\Shared\Schemas\ShopAdminUserForm;
use App\Filament\Shared\Tables\ShopAdminsTable;
use App\Filament\Tenant\Resources\ShopUsers\Pages\CreateShopUser;
use App\Filament\Tenant\Resources\ShopUsers\Pages\EditShopUser;
use App\Filament\Tenant\Resources\ShopUsers\Pages\ListShopUsers;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ShopUserResource extends Resource
{
    use ScopesToCurrentTenant;

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'Доступ к панели';

    protected static ?string $modelLabel = 'пользователь';

    protected static ?string $pluralModelLabel = 'доступ к панели';

    protected static ?int $navigationSort = 9;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('role', 'tenant_admin');
    }

    public static function form(Schema $schema): Schema
    {
        return ShopAdminUserForm::configure($schema, includeTenantSelect: false);
    }

    public static function table(Table $table): Table
    {
        return ShopAdminsTable::configure($table, showTenantColumn: false);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListShopUsers::route('/'),
            'create' => CreateShopUser::route('/create'),
            'edit' => EditShopUser::route('/{record}/edit'),
        ];
    }
}
