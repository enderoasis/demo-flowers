<?php

namespace App\Filament\Tenant\Resources\ShopUsers\Pages;

use App\Filament\Tenant\Resources\ShopUsers\ShopUserResource;
use App\Filament\Shared\Concerns\IssuesShopAdminCredentials;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditShopUser extends EditRecord
{
    use IssuesShopAdminCredentials;

    protected static string $resource = ShopUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['role'] = 'tenant_admin';

        if (filled($data['password'] ?? null)) {
            $this->issuedPassword = $data['password'];
        }

        return $data;
    }

    protected function afterSave(): void
    {
        if (filled($this->issuedPassword)) {
            $this->notifyShopAdminCredentials($this->getRecord());
            $this->issuedPassword = null;
        }
    }
}
