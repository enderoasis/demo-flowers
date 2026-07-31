<?php

namespace App\Filament\MissionControl\Resources\ShopAdmins\Pages;

use App\Filament\MissionControl\Resources\ShopAdmins\ShopAdminResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListShopAdmins extends ListRecords
{
    protected static string $resource = ShopAdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
