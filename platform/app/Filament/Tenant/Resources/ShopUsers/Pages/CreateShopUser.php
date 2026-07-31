<?php

namespace App\Filament\Tenant\Resources\ShopUsers\Pages;

use App\Filament\Tenant\Resources\ShopUsers\ShopUserResource;
use App\Filament\Shared\Concerns\IssuesShopAdminCredentials;
use Filament\Resources\Pages\CreateRecord;

class CreateShopUser extends CreateRecord
{
    use IssuesShopAdminCredentials;

    protected static string $resource = ShopUserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data = ShopUserResource::mutateFormDataBeforeCreate($data);

        return $this->assignShopAdminRole($data);
    }

    protected function afterCreate(): void
    {
        $this->notifyShopAdminCredentials($this->getRecord());
    }
}
