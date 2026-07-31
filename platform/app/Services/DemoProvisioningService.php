<?php

namespace App\Services;

use Illuminate\Support\Str;

class DemoProvisioningService
{
    public function buildMetadata(array $payload): array
    {
        $slug = Str::slug($payload['shop_name']);

        return [
            'shop_name' => $payload['shop_name'],
            'slug' => $slug,
            'city' => $payload['city'],
            'phone' => $payload['phone'],
            'whatsapp' => $payload['whatsapp'] ?? null,
            'email' => $payload['email'] ?? null,
            'address' => $payload['address'] ?? null,
            'branding' => [
                'logo_url' => $payload['logo_url'] ?? null,
                'primary_color' => $payload['primary_color'] ?? '#e91e63',
                'secondary_color' => $payload['secondary_color'] ?? '#6d4c41',
            ],
            'contacts' => [
                'instagram' => $payload['instagram'] ?? null,
                'facebook' => $payload['facebook'] ?? null,
                'working_hours' => $payload['working_hours'] ?? null,
                'delivery_info' => $payload['delivery_info'] ?? null,
            ],
            'seo' => [
                'title' => "{$payload['shop_name']} - Flowers in {$payload['city']}",
                'description' => $payload['short_description'] ?? null,
            ],
            'hero' => [
                'title' => $payload['hero_title'] ?? "Fresh flowers in {$payload['city']}",
                'subtitle' => $payload['hero_subtitle'] ?? null,
                'short_description' => $payload['short_description'] ?? null,
            ],
            'products' => collect(explode(',', $payload['featured_products'] ?? ''))
                ->map(fn ($item) => trim($item))
                ->filter()
                ->values()
                ->all(),
            'categories' => collect(explode(',', $payload['initial_categories'] ?? ''))
                ->map(fn ($item) => trim($item))
                ->filter()
                ->values()
                ->all(),
            'provisioning' => [
                'demo_domain' => config('demo_generator.defaults.demo_domain'),
                'demo_url' => sprintf(
                    'https://%s.%s',
                    $slug,
                    config('demo_generator.defaults.demo_domain')
                ),
                'pipeline_status' => 'queued',
            ],
        ];
    }
}
