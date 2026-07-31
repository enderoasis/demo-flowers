<?php

namespace App\Filament\Tenant\Resources\Coupons\Pages;

use App\Filament\Tenant\Resources\Coupons\CouponResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCoupon extends CreateRecord
{
    protected static string $resource = CouponResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['tenant_id'] = tenant()?->getTenantKey();
        $data['used_count'] = $data['used_count'] ?? 0;

        return $data;
    }
}
