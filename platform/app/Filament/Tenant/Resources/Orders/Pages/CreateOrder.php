<?php

namespace App\Filament\Tenant\Resources\Orders\Pages;

use App\Filament\Tenant\Resources\Orders\OrderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['tenant_id'] = tenant()?->getTenantKey();
        $data['ordered_at'] = $data['ordered_at'] ?? now();
        $data['unit_price'] = $data['unit_price'] ?? 0;
        $data['total_price'] = $data['total_price'] ?? ($data['final_total'] ?? 0);
        $data['discount_amount'] = $data['discount_amount'] ?? 0;

        return $data;
    }
}
