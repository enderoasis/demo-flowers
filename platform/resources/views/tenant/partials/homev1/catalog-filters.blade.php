@php
    $filters = $catalogFilters ?? ['category' => null, 'q' => '', 'sort' => 'default', 'per_page' => 12];
    $filterCategories = $filterCategories ?? $categories ?? collect();
    $perPageOptions = $perPageOptions ?? [12, 24, 36];
    $activeCategory = $filters['category'] ?? '';
@endphp
<div class="tenant-catalog__filters">
    <form method="get" action="{{ route('tenant.home') }}" class="tenant-catalog__filters-form" data-catalog-auto-submit>
        <div class="tenant-catalog__filters-fields">
            @if($filterCategories->isNotEmpty())
                <div class="tenant-catalog__control tenant-catalog__control--category">
                    <label class="tenant-catalog__control-label" for="catalog-category">{{ __('storefront.catalog.filter_category') }}</label>
                    <select id="catalog-category" name="category" class="tenant-catalog__select tenant-catalog__select--category js-no-custom-select">
                        <option value="" @selected($activeCategory === null || $activeCategory === '')>{{ __('storefront.catalog.all_categories') }}</option>
                        @foreach($filterCategories as $category)
                            <option value="{{ $category->slug }}" @selected($activeCategory === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="tenant-catalog__control tenant-catalog__control--search">
                <label class="tenant-catalog__control-label" for="catalog-search">{{ __('storefront.catalog.search_in_catalog') }}</label>
                <input
                    id="catalog-search"
                    type="search"
                    name="q"
                    class="tenant-catalog__search form-control"
                    value="{{ $filters['q'] }}"
                    placeholder="{{ __('storefront.search.placeholder') }}"
                    maxlength="200"
                >
            </div>
            <div class="tenant-catalog__control">
                <label class="tenant-catalog__control-label" for="catalog-per-page">{{ __('storefront.catalog.per_page') }}</label>
                <select id="catalog-per-page" name="per_page" class="tenant-catalog__select tenant-catalog__select--per-page js-no-custom-select">
                    @foreach($perPageOptions as $option)
                        <option value="{{ $option }}" @selected((int) $filters['per_page'] === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
            <div class="tenant-catalog__control">
                <label class="tenant-catalog__control-label" for="catalog-sort">{{ __('storefront.catalog.sort_default') }}</label>
                <select id="catalog-sort" name="sort" class="tenant-catalog__select tenant-catalog__select--sort js-no-custom-select">
                    <option value="default" @selected($filters['sort'] === 'default')>{{ __('storefront.catalog.sort_default') }}</option>
                    <option value="price_asc" @selected($filters['sort'] === 'price_asc')>{{ __('storefront.catalog.sort_price_asc') }}</option>
                    <option value="price_desc" @selected($filters['sort'] === 'price_desc')>{{ __('storefront.catalog.sort_price_desc') }}</option>
                    <option value="name" @selected($filters['sort'] === 'name')>{{ __('storefront.catalog.sort_name') }}</option>
                </select>
            </div>
            <div class="tenant-catalog__control tenant-catalog__control--submit">
                <span class="tenant-catalog__control-label" aria-hidden="true">&nbsp;</span>
                <button type="submit" class="tenant-catalog__apply-btn">{{ __('storefront.search.submit') }}</button>
            </div>
        </div>
    </form>
</div>
