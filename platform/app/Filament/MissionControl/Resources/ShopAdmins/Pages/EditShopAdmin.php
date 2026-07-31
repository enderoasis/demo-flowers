<?php

namespace App\Filament\MissionControl\Resources\ShopAdmins\Pages;

use App\Filament\MissionControl\Resources\ShopAdmins\ShopAdminResource;
use App\Filament\Shared\Concerns\IssuesShopAdminCredentials;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditShopAdmin extends EditRecord
{
    use IssuesShopAdminCredentials;

    protected static string $resource = ShopAdminResource::class;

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
