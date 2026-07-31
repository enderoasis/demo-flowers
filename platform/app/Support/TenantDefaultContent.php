<?php

namespace App\Support;

use App\Models\Tenant;

class TenantDefaultContent
{
    public static function deliveryBody(Tenant $tenant): string
    {
        return TenantContentResolver::resolveBody($tenant, 'delivery');
    }

    public static function contactBody(Tenant $tenant): string
    {
        return TenantContentResolver::resolveBody($tenant, 'contact');
    }

    public static function paymentBody(Tenant $tenant): string
    {
        return TenantContentResolver::resolveBody($tenant, 'payment');
    }

    public static function pages(Tenant $tenant): array
    {
        return [
            'delivery' => [
                'title' => TenantContentResolver::resolveTitle($tenant, 'delivery'),
                'body' => self::deliveryBody($tenant),
            ],
            'contact' => [
                'title' => TenantContentResolver::resolveTitle($tenant, 'contact'),
                'body' => self::contactBody($tenant),
            ],
            'payment' => [
                'title' => TenantContentResolver::resolveTitle($tenant, 'payment'),
                'body' => self::paymentBody($tenant),
            ],
        ];
    }
}
