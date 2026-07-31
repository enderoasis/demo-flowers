<?php

namespace App\Filament\MissionControl\Resources\Tenants\Pages;

use App\Filament\MissionControl\Resources\Tenants\TenantResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTenant extends CreateRecord
{
    protected static string $resource = TenantResource::class;
}
