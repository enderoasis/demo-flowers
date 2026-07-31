<?php

namespace App\Filament\MissionControl\Resources\Leads\Pages;

use App\Filament\MissionControl\Resources\Leads\LeadResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLead extends CreateRecord
{
    protected static string $resource = LeadResource::class;
}
