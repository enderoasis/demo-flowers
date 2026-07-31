<?php

namespace App\Filament\MissionControl\Resources\ShopAdmins\Pages;

use App\Filament\MissionControl\Resources\ShopAdmins\ShopAdminResource;
use App\Filament\Shared\Concerns\IssuesShopAdminCredentials;
use Filament\Resources\Pages\CreateRecord;

class CreateShopAdmin extends CreateRecord
{
    use IssuesShopAdminCredentials;

    protected static string $resource = ShopAdminResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->assignShopAdminRole($data);
    }

    protected function afterCreate(): void
    {
        $this->notifyShopAdminCredentials($this->getRecord());
    }
}
