<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Collection;

final class StorefrontCatalog
{
    private const PER_PAGE_OPTIONS = [12, 24, 36];

    private const SORT_OPTIONS = ['default', 'price_asc', 'price_desc', 'name'];

    /**
     * @return array{
     *     products: LengthAwarePaginator,
     *     filters: array{category: ?string, q: string, sort: string, per_page: int},
     *     is_demo: bool,
     *     total_unfiltered: int
     * }
     */
    public static function paginate(int|string $tenantId, Request $request): array
    {
        $filters = self::normalizeFilters($request);

        $baseCount = Product::query()
            ->where('tenant_id', $tenantId)
            ->where('is_active', true)
            ->count();

        if ($baseCount > 0) {
            $query = Product::query()
                ->where('tenant_id', $tenantId)
                ->where('is_active', true);

            self::applyCategoryFilter($query, $tenantId, $filters['category']);
            self::applySearchFilter($query, $filters['q']);
            self::applySort($query, $filters['sort']);

            $products = $query
                ->paginate($filters['per_page'])
                ->withQueryString();

            return [
                'products' => $products,
                'filters' => $filters,
                'is_demo' => false,
                'total_unfiltered' => $baseCount,
            ];
        }

        $collection = DemoCatalog::products();
        $totalUnfiltered = $collection->count();

        if ($filters['q'] !== '') {
            $needle = mb_strtolower($filters['q']);
            $collection = $collection->filter(static function (Product $product) use ($needle) {
                $name = mb_strtolower((string) $product->name);
                $description = mb_strtolower((string) ($product->description ?? ''));

                return str_contains($name, $needle) || str_contains($description, $needle);
            });
        }

        if ($filters['category'] !== null && $filters['category'] !== '') {
            $categorySlug = $filters['category'];
            $collection = $collection->filter(static function (Product $product) use ($categorySlug) {
                return (string) $product->getAttribute('demo_category_slug') === $categorySlug;
            });
        }

        $collection = self::sortCollection($collection, $filters['sort']);

        $page = max(1, (int) $request->query('page', 1));
        $perPage = $filters['per_page'];
        $total = $collection->count();
        $items = $collection->slice(($page - 1) * $perPage, $perPage)->values();

        $products = new Paginator(
            $items,
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return [
            'products' => $products,
            'filters' => $filters,
            'is_demo' => true,
            'total_unfiltered' => $totalUnfiltered,
        ];
    }

    /**
     * @return array{category: ?string, q: string, sort: string, per_page: int}
     */
    public static function normalizeFilters(Request $request): array
    {
        $sort = (string) $request->query('sort', 'default');
        if (! in_array($sort, self::SORT_OPTIONS, true)) {
            $sort = 'default';
        }

        $perPage = (int) $request->query('per_page', (int) config('storefront.catalog_per_page', 12));
        if (! in_array($perPage, self::PER_PAGE_OPTIONS, true)) {
            $perPage = (int) config('storefront.catalog_per_page', 12);
        }

        $category = $request->query('category');
        $category = is_string($category) && $category !== '' ? $category : null;

        $q = trim((string) $request->query('q', ''));

        return [
            'category' => $category,
            'q' => $q,
            'sort' => $sort,
            'per_page' => $perPage,
        ];
    }

    /** @return list<int> */
    public static function perPageOptions(): array
    {
        return self::PER_PAGE_OPTIONS;
    }

    /**
     * Categories shown in catalog filters (DB or demo fallback).
     *
     * @return Collection<int, Category>
     */
    public static function filterCategories(int|string $tenantId, bool $isDemo): Collection
    {
        if (! $isDemo) {
            $fromDb = Category::query()
                ->where('tenant_id', $tenantId)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            if ($fromDb->isNotEmpty()) {
                return $fromDb;
            }

            $usedCategoryIds = Product::query()
                ->where('tenant_id', $tenantId)
                ->where('is_active', true)
                ->whereNotNull('category_id')
                ->distinct()
                ->pluck('category_id');

            if ($usedCategoryIds->isNotEmpty()) {
                return Category::query()
                    ->where('tenant_id', $tenantId)
                    ->whereIn('id', $usedCategoryIds)
                    ->orderBy('sort_order')
                    ->get();
            }
        }

        return DemoCatalog::categories();
    }

    private static function applyCategoryFilter($query, int|string $tenantId, ?string $categorySlug): void
    {
        if ($categorySlug === null) {
            return;
        }

        $categoryId = Category::query()
            ->where('tenant_id', $tenantId)
            ->where('is_active', true)
            ->where('slug', $categorySlug)
            ->value('id');

        if ($categoryId === null) {
            $query->whereRaw('1 = 0');

            return;
        }

        $query->where('category_id', $categoryId);
    }

    private static function applySearchFilter($query, string $q): void
    {
        if ($q === '') {
            return;
        }

        $like = '%'.$q.'%';
        $query->where(static function ($inner) use ($like) {
            $inner->where('name', 'like', $like)
                ->orWhere('description', 'like', $like);
        });
    }

    private static function applySort($query, string $sort): void
    {
        match ($sort) {
            'price_asc' => $query->orderBy('price')->orderBy('sort_order'),
            'price_desc' => $query->orderByDesc('price')->orderBy('sort_order'),
            'name' => $query->orderBy('name')->orderBy('sort_order'),
            default => $query->orderBy('sort_order')->orderBy('id'),
        };
    }

    /**
     * @param  Collection<int, Product>  $collection
     * @return Collection<int, Product>
     */
    private static function sortCollection(Collection $collection, string $sort): Collection
    {
        return match ($sort) {
            'price_asc' => $collection->sortBy(static fn (Product $p) => (float) $p->price)->values(),
            'price_desc' => $collection->sortByDesc(static fn (Product $p) => (float) $p->price)->values(),
            'name' => $collection->sortBy(static fn (Product $p) => (string) $p->name)->values(),
            default => $collection->sortBy(static fn (Product $p) => (int) ($p->sort_order ?? 0))->values(),
        };
    }
}
