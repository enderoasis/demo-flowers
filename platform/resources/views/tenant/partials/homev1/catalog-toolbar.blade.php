@php
    $filters = $catalogFilters ?? ['category' => null, 'q' => '', 'sort' => 'default', 'per_page' => 12];
    $filterCategories = $filterCategories ?? $categories ?? collect();
    $from = $products->total() > 0 ? $products->firstItem() : 0;
    $to = $products->total() > 0 ? $products->lastItem() : 0;
    $total = $products->total();
@endphp
<div class="tenant-catalog__toolbar row">
    <div class="col-xs-12 tenant-catalog__toolbar-left">
        @if($filterCategories->isNotEmpty())
            <button type="button" class="tenant-catalog__filters-toggle hidden-lg hidden-md" data-catalog-filters-toggle aria-expanded="false">
                {{ __('storefront.catalog.filters') }}
            </button>
        @endif
        <button type="button" class="tenant-catalog__view-btn is-active" data-catalog-view="grid" title="Grid"><i class="fas fa-th"></i></button>
        <button type="button" class="tenant-catalog__view-btn" data-catalog-view="list" title="List"><i class="fas fa-list"></i></button>
        <span class="tenant-catalog__results">
            {{ __('storefront.catalog.showing_results', ['from' => $from, 'to' => $to, 'total' => $total]) }}
        </span>
    </div>
</div>
