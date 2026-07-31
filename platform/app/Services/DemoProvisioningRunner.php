<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Domain;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\TenantProvisioningRun;
use App\Services\Media\CloudinaryMediaService;
use App\Support\TenantDefaultContent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoProvisioningRunner
{
    public function __construct(
        private readonly CloudinaryMediaService $cloudinaryMediaService
    ) {
    }

    public function run(array $metadata, string $storagePath): array
    {
        $run = TenantProvisioningRun::create([
            'shop_name' => $metadata['shop_name'],
            'slug' => $metadata['slug'],
            'status' => 'running',
            'steps' => [
                'create_tenant' => 'pending',
                'attach_demo_domain' => 'pending',
                'seed_catalog' => 'pending',
            ],
            'message' => 'Провижининг запущен',
        ]);

        try {
            DB::beginTransaction();

            $branding = $metadata['branding'] ?? [];
            if (! empty($branding['logo_url'])) {
                $uploadedLogo = $this->cloudinaryMediaService->uploadRemoteImage(
                    $branding['logo_url'],
                    'tenants/' . $metadata['slug'] . '/branding'
                );
                if ($uploadedLogo) {
                    $branding['logo_url'] = $uploadedLogo;
                }
            }

            $tenant = Tenant::updateOrCreate(
                ['slug' => $metadata['slug']],
                [
                    'name' => $metadata['shop_name'],
                    'city' => $metadata['city'],
                    'phone' => $metadata['phone'],
                    'status' => 'demo',
                    'metadata_path' => $storagePath,
                    'demo_url' => $metadata['provisioning']['demo_url'],
                    'demo_expires_at' => now()->addDays(14),
                    'data' => [
                        'branding' => $branding,
                        'contacts' => $metadata['contacts'] ?? [],
                        'hero' => $metadata['hero'] ?? [],
                        'seo' => $metadata['seo'] ?? [],
                        'content' => TenantDefaultContent::pages(
                            new Tenant([
                                'name' => $metadata['shop_name'],
                                'city' => $metadata['city'],
                                'phone' => $metadata['phone'],
                                'data' => [
                                    'contacts' => $metadata['contacts'] ?? [],
                                    'address' => $metadata['address'] ?? null,
                                ],
                            ])
                        ),
                    ],
                ]
            );

            $steps = $run->steps;
            $steps['create_tenant'] = 'done';
            $run->update([
                'tenant_id' => $tenant->id,
                'steps' => $steps,
                'message' => 'Тенант создан',
            ]);

            $demoDomain = sprintf(
                '%s.%s',
                $metadata['slug'],
                config('demo_generator.defaults.demo_domain')
            );

            Domain::updateOrCreate(
                ['domain' => $demoDomain],
                [
                    'tenant_id' => $tenant->id,
                    'type' => 'demo',
                    'ownership_model' => 'platform_managed',
                    'status' => 'verified',
                    'transfer_status' => 'na',
                    'dns_verified_at' => now(),
                ]
            );

            $steps['attach_demo_domain'] = 'done';

            $this->seedCatalog($tenant, $metadata);
            $steps['seed_catalog'] = 'done';

            $run->update([
                'status' => 'completed',
                'steps' => $steps,
                'message' => 'Провижининг завершен',
            ]);

            DB::commit();

            return [$tenant, $run];
        } catch (\Throwable $e) {
            DB::rollBack();

            $run->update([
                'status' => 'failed',
                'message' => mb_substr($e->getMessage(), 0, 240),
            ]);

            throw $e;
        }
    }

    private function seedCatalog(Tenant $tenant, array $metadata): void
    {
        $categories = $metadata['categories'] ?? [];
        if (empty($categories)) {
            $categories = ['Букеты', 'Розы', 'Подарочные наборы'];
        }

        $categoryMap = [];
        foreach ($categories as $index => $categoryName) {
            $category = Category::updateOrCreate(
                [
                    'tenant_id' => $tenant->id,
                    'slug' => Str::slug($categoryName),
                ],
                [
                    'name' => $categoryName,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
            $categoryMap[] = $category;
        }

        $products = $metadata['products'] ?? [];
        if (empty($products)) {
            $products = ['Классический букет роз', 'Нежный микс тюльпанов', 'Праздничная композиция'];
        }

        foreach ($products as $index => $productName) {
            $category = $categoryMap[$index % count($categoryMap)] ?? null;

            Product::updateOrCreate(
                [
                    'tenant_id' => $tenant->id,
                    'slug' => Str::slug($productName),
                ],
                [
                    'category_id' => $category?->id,
                    'name' => $productName,
                    'description' => 'Свежая цветочная композиция с доставкой в день заказа.',
                    'price' => 15000 + ($index * 2500),
                    'old_price' => null,
                    'image_url' => null,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
