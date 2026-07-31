<?php

namespace App\Filament\MissionControl\Resources\TenantInvoices\Pages;

use App\Filament\MissionControl\Resources\TenantInvoices\TenantInvoiceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTenantInvoice extends CreateRecord
{
    protected static string $resource = TenantInvoiceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['issued_at'] = $data['issued_at'] ?? now();
        $data['reminders_count'] = $data['reminders_count'] ?? 0;

        return $data;
    }
}
