<?php

namespace App\Filament\Shared\Support;

class ShopAdminLoginUrl
{
    public static function forTenant(?\App\Models\Tenant $tenant): string
    {
        $domain = $tenant?->domains()->orderBy('id')->value('domain');
        if (! $domain) {
            return '/admin/login';
        }

        $appUrl = config('app.url', 'http://localhost');
        $parsed = parse_url($appUrl);
        $scheme = $parsed['scheme'] ?? 'http';
        $port = isset($parsed['port']) ? ':'.$parsed['port'] : '';

        return "{$scheme}://{$domain}{$port}/admin/login";
    }
}
