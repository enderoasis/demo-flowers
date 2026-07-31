<?php

namespace App\Filament\MissionControl\Resources\TenantInvoices;

use App\Filament\MissionControl\Resources\TenantInvoices\Pages\CreateTenantInvoice;
use App\Filament\MissionControl\Resources\TenantInvoices\Pages\EditTenantInvoice;
use App\Filament\MissionControl\Resources\TenantInvoices\Pages\ListTenantInvoices;
use App\Filament\MissionControl\Resources\TenantInvoices\Schemas\TenantInvoiceForm;
use App\Filament\MissionControl\Resources\TenantInvoices\Tables\TenantInvoicesTable;
use App\Models\TenantInvoice;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TenantInvoiceResource extends Resource
{
    protected static ?string $model = TenantInvoice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Оплаты';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return TenantInvoiceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TenantInvoicesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTenantInvoices::route('/'),
            'create' => CreateTenantInvoice::route('/create'),
            'edit' => EditTenantInvoice::route('/{record}/edit'),
        ];
    }
}
