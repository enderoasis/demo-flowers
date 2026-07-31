<?php

namespace App\Filament\MissionControl\Resources\Domains;

use App\Filament\MissionControl\Resources\Domains\Pages\CreateDomain;
use App\Filament\MissionControl\Resources\Domains\Pages\EditDomain;
use App\Filament\MissionControl\Resources\Domains\Pages\ListDomains;
use App\Filament\MissionControl\Resources\Domains\Schemas\DomainForm;
use App\Filament\MissionControl\Resources\Domains\Tables\DomainsTable;
use App\Models\Domain;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DomainResource extends Resource
{
    protected static ?string $model = Domain::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    protected static ?string $navigationLabel = 'Домены';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return DomainForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DomainsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDomains::route('/'),
            'create' => CreateDomain::route('/create'),
            'edit' => EditDomain::route('/{record}/edit'),
        ];
    }
}
