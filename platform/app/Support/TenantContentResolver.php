<?php

namespace App\Support;

use App\Models\Tenant;

class TenantContentResolver
{
    public static function resolveTitle(Tenant $tenant, string $pageKey): string
    {
        $locale = app()->getLocale();
        $vars = self::tenantVars($tenant);

        $localized = data_get($tenant, "data.content.{$pageKey}.{$locale}.title");
        if (filled($localized)) {
            return (string) $localized;
        }

        if ($locale === 'ru') {
            $legacy = data_get($tenant, "data.content.{$pageKey}.title");
            if (filled($legacy)) {
                return (string) $legacy;
            }
        }

        return (string) __("pages.{$pageKey}.title", $vars);
    }

    public static function resolveBody(Tenant $tenant, string $pageKey): string
    {
        $locale = app()->getLocale();
        $vars = self::tenantVars($tenant);

        $localized = data_get($tenant, "data.content.{$pageKey}.{$locale}.body");
        if (filled($localized)) {
            return (string) $localized;
        }

        if ($locale === 'ru') {
            $legacy = data_get($tenant, "data.content.{$pageKey}.body");
            if (filled($legacy)) {
                return (string) $legacy;
            }
        }

        return (string) __("pages.{$pageKey}.body", $vars);
    }

    /**
     * @return array<string, string>
     */
    public static function tenantVars(Tenant $tenant): array
    {
        $phone = (string) $tenant->phone;
        $whatsapp = (string) data_get($tenant, 'data.contacts.whatsapp', $phone);

        return [
            'name' => (string) $tenant->name,
            'city' => CityLocalizer::localize((string) $tenant->city),
            'phone' => $phone,
            'whatsapp' => $whatsapp,
            'working_hours' => (string) data_get($tenant, 'data.contacts.working_hours', __('storefront.defaults.working_hours')),
            'address' => (string) data_get($tenant, 'data.address', __('storefront.defaults.address')),
        ];
    }
}
