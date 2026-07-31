<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DemoCatalog
{
    /**
     * @return Collection<int, Product>
     */
    public static function products(): Collection
    {
        $items = trans('storefront.catalog.demo_products');

        return collect($items)->map(
            static fn (array $item, int $index) => self::makeProduct($item, $index)
        );
    }

    public static function findBySlug(string $slug): ?Product
    {
        foreach (trans('storefront.catalog.demo_products') as $index => $item) {
            $itemSlug = (string) ($item['slug'] ?? Str::slug((string) $item['name']));
            if ($itemSlug === $slug) {
                return self::makeProduct($item, (int) $index);
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private static function makeProduct(array $item, int $index): Product
    {
        $pool = Product::DEFAULT_CATALOG_IMAGES;
        $demoImages = $item['images'] ?? [];
        if ($demoImages === [] && isset($item['image'])) {
            $demoImages = ['/img/'.$item['image']];
        }
        if (count($demoImages) < 2 && $pool !== []) {
            $idx = $index % count($pool);
            $demoImages = [
                $pool[$idx],
                $pool[($idx + 1) % count($pool)],
                $pool[($idx + 2) % count($pool)],
            ];
        }

        $product = new Product([
            'name' => (string) $item['name'],
            'slug' => (string) ($item['slug'] ?? Str::slug((string) $item['name'])),
            'price' => (float) $item['price'],
            'old_price' => isset($item['old_price']) ? (float) $item['old_price'] : null,
            'description' => (string) ($item['description'] ?? __('storefront.product.demo_description')),
            'is_active' => true,
            'sort_order' => $index,
        ]);
        $product->image_urls = $demoImages;
        if (isset($item['category_slug'])) {
            $product->setAttribute('demo_category_slug', (string) $item['category_slug']);
        }

        return $product;
    }

    /**
     * @return Collection<int, Category>
     */
    public static function categories(): Collection
    {
        $items = trans('storefront.catalog.demo_categories');
        if (! is_array($items) || $items === []) {
            return collect();
        }

        return collect($items)->map(static function (array $item, int $index) {
            return new Category([
                'name' => (string) ($item['name'] ?? ''),
                'slug' => (string) ($item['slug'] ?? Str::slug((string) ($item['name'] ?? 'cat-'.$index))),
                'is_active' => true,
                'sort_order' => $index,
            ]);
        });
    }

    public static function badgeFor(Product $product, int $index = 0): ?string
    {
        foreach (trans('storefront.catalog.demo_products') as $item) {
            if (! is_array($item)) {
                continue;
            }

            $slug = (string) ($item['slug'] ?? Str::slug((string) $item['name']));
            if ($slug !== $product->slug) {
                continue;
            }

            return isset($item['badge']) ? (string) $item['badge'] : null;
        }

        return null;
    }
}
