@php
    $filters = $catalogFilters ?? ['category' => null, 'q' => '', 'sort' => 'default', 'per_page' => 12];
    $filterCategories = $filterCategories ?? $categories ?? collect();
    $activeSlug = $filters['category'] ?? null;
    $catalogQuery = static function (?string $categorySlug = null) use ($filters) {
        $params = [
            'q' => $filters['q'] !== '' ? $filters['q'] : null,
            'sort' => $filters['sort'] !== 'default' ? $filters['sort'] : null,
            'per_page' => (int) $filters['per_page'] !== 12 ? $filters['per_page'] : null,
        ];
        if ($categorySlug !== null && $categorySlug !== '') {
            $params['category'] = $categorySlug;
        }

        return array_filter($params, static fn ($v) => $v !== null && $v !== '');
    };
@endphp
@if($filterCategories->isNotEmpty())
    <aside class="col-lg-3 col-md-3 col-sm-12 col-xs-12 tenant-catalog__sidebar sidebar" id="tenant-catalog-sidebar">
        <div class="tenant-catalog__sidebar-panel" id="tenant-catalog-filters-panel">
            <ul class="list-group list-1 tenant-catalog__category-list">
                <li class="list-group-item tenant-catalog__category-heading">{{ __('storefront.catalog.categories') }}</li>
                <li class="list-group-item @if($activeSlug === null || $activeSlug === '') active @endif">
                    <a href="{{ route('tenant.home', $catalogQuery(null)) }}">{{ __('storefront.catalog.all_categories') }}</a>
                </li>
                @foreach($filterCategories as $category)
                    <li class="list-group-item @if($activeSlug === $category->slug) active @endif">
                        <a href="{{ route('tenant.home', $catalogQuery($category->slug)) }}">{{ $category->name }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>
@endif
