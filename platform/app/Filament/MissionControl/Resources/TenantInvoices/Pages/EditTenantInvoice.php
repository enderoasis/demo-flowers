<?php

namespace App\Filament\MissionControl\Resources\TenantInvoices\Pages;

use App\Filament\MissionControl\Resources\TenantInvoices\TenantInvoiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTenantInvoice extends EditRecord
{
    protected static string $resource = TenantInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
