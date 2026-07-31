<?php

namespace App\Models;

use App\Support\ProductImageUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    /** @var list<string> */
    public const DEFAULT_CATALOG_IMAGES = [
        '/img/collec-1.jpg',
        '/img/collec-2.jpg',
        '/img/collec-3.jpg',
        '/img/collec-4.jpg',
    ];

    private const PLACEHOLDER_IMAGE_PATHS = [
        '/img/340x420.png',
        'img/340x420.png',
        '/img/315x400.png',
        'img/315x400.png',
    ];

    protected $fillable = [
        'tenant_id',
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock_qty',
        'low_stock_threshold',
        'old_price',
        'image_url',
        'image_urls',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'stock_qty' => 'integer',
        'low_stock_threshold' => 'integer',
        'is_active' => 'boolean',
        'image_urls' => 'array',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Demo storefronts and products with stock_qty 0 do not block sales on the vitrine.
     */
    public function tracksInventory(): bool
    {
        $tenant = $this->relationLoaded('tenant') ? $this->tenant : tenant();

        if ($tenant?->isDemoStorefront()) {
            return false;
        }

        return (int) $this->stock_qty > 0;
    }

    public function hasStockFor(int $quantity): bool
    {
        if (! $this->tracksInventory()) {
            return true;
        }

        return (int) $this->stock_qty >= max(1, $quantity);
    }

    public function decrementStockIfTracked(int $quantity): void
    {
        if (! $this->tracksInventory()) {
            return;
        }

        $this->decrement('stock_qty', max(1, $quantity));
    }

    public function getDisplayImageUrlAttribute(): string
    {
        $imageUrl = trim((string) ($this->image_url ?? ''));
        if ($imageUrl !== '' && ! in_array($imageUrl, self::PLACEHOLDER_IMAGE_PATHS, true)) {
            return $imageUrl;
        }

        return $this->resolveDefaultCatalogImageUrl();
    }

    /**
     * @return list<string>
     */
    public function getGalleryImageUrlsAttribute(): array
    {
        $urls = $this->image_urls;
        if (is_array($urls) && $urls !== []) {
            $normalized = [];
            foreach ($urls as $url) {
                $url = trim((string) $url);
                if ($url !== '' && ! in_array($url, self::PLACEHOLDER_IMAGE_PATHS, true)) {
                    $normalized[] = $url;
                }
            }
            if ($normalized !== []) {
                return array_values(array_unique($normalized));
            }
        }

        $primary = trim((string) ($this->image_url ?? ''));
        if ($primary !== '' && ! in_array($primary, self::PLACEHOLDER_IMAGE_PATHS, true)) {
            return [$primary];
        }

        return $this->resolveDefaultGalleryImageUrls();
    }

    /**
     * @return list<string>
     */
    public function getDetailGalleryImageUrlsAttribute(): array
    {
        return ProductImageUrl::mapForDetail($this->gallery_image_urls);
    }

    /**
     * @return list<string>
     */
    private function resolveDefaultGalleryImageUrls(): array
    {
        $images = self::DEFAULT_CATALOG_IMAGES;
        if ($images === []) {
            return ['/img/340x420.png'];
        }

        $key = (int) ($this->id ?? 0);
        if ($key === 0) {
            $key = (int) ($this->sort_order ?? 0);
        }

        $index = abs($key) % count($images);
        $count = count($images);

        return [
            $images[$index],
            $images[($index + 1) % $count],
            $images[($index + 2) % $count],
        ];
    }

    private function resolveDefaultCatalogImageUrl(): string
    {
        return $this->resolveDefaultGalleryImageUrls()[0];
    }
}
