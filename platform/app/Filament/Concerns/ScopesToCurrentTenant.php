<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait ScopesToCurrentTenant
{
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $tenant = tenant();
        if (! $tenant) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where($query->getModel()->getTable() . '.tenant_id', $tenant->getTenantKey());
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $tenant = tenant();
        if ($tenant) {
            $data['tenant_id'] = $tenant->getTenantKey();
        }

        return $data;
    }

    protected function mutateFormDataBeforeCreateOnPage(array $data): array
    {
        return static::mutateFormDataBeforeCreate($data);
    }

    public static function canViewAny(): bool
    {
        return tenant() !== null;
    }

    public static function canCreate(): bool
    {
        return tenant() !== null;
    }

    public static function canEdit(Model $record): bool
    {
        $tenant = tenant();

        return $tenant && (int) $record->getAttribute('tenant_id') === (int) $tenant->getTenantKey();
    }

    public static function canDelete(Model $record): bool
    {
        return static::canEdit($record);
    }
}
