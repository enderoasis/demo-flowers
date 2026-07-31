<main class="tenant-home">
<div class="content-search">
    <div class="container container-100">
        <i class="far fa-times-circle" id="close-search"></i>
        <h3 class="text-center">{{ __('storefront.search.title') }}</h3>
        <form method="get" action="{{ route('tenant.home') }}" role="search" style="position: relative;">
            <input type="text" class="form-control control-search" value="{{ $catalogFilters['q'] ?? '' }}" autocomplete="off" placeholder="{{ __('storefront.search.placeholder') }}" aria-label="SEARCH" name="q">
            @if(filled($catalogFilters['category'] ?? null))
                <input type="hidden" name="category" value="{{ $catalogFilters['category'] }}">
            @endif
            @if(($catalogFilters['sort'] ?? 'default') !== 'default')
                <input type="hidden" name="sort" value="{{ $catalogFilters['sort'] }}">
            @endif
            @if((int) ($catalogFilters['per_page'] ?? 12) !== 12)
                <input type="hidden" name="per_page" value="{{ $catalogFilters['per_page'] }}">
            @endif
            <button class="button_search" type="submit">{{ __('storefront.search.submit') }}</button>
        </form>
    </div>
</div>

@if(session('status'))
    <div class="container" style="padding-top:12px;">
        <div class="tenant-alert">{{ session('status') }}</div>
    </div>
@endif

@php
    $catalogCity = \App\Support\CityLocalizer::localize($tenant->city);
    $isDemo = $catalogIsDemo ?? false;
    $filterCategories = $filterCategories ?? $categories ?? collect();
    $hasSidebar = $filterCategories->isNotEmpty();
    $mainColClass = $hasSidebar ? 'col-lg-9 col-md-9 col-sm-12 col-xs-12' : 'col-lg-12 col-md-12 col-sm-12 col-xs-12';
@endphp

<div class="container collection tenant-catalog" id="showcase-2">
    <h1>{{ __('storefront.catalog.page_title', ['city' => $catalogCity]) }}</h1>
    <h2>{{ __('storefront.catalog.page_lead', ['name' => $tenant->name]) }}</h2>

    @include('tenant.partials.homev1.catalog-filters')

    <div class="row tenant-catalog__layout">
        @include('tenant.partials.homev1.catalog-sidebar')

        <div class="{{ $mainColClass }} tenant-catalog__main">
            @include('tenant.partials.homev1.catalog-toolbar')

            <div class="gallery clearfix">
                <figure>
                    <div class="row catalog-products" data-catalog-grid>
                        @forelse($products as $product)
                            @php
                                if ($isDemo) {
                                    $badge = \App\Support\DemoCatalog::badgeFor($product, $loop->index);
                                    $hot = $badge === 'hot';
                                    $sale = $badge === 'sale' || (filled($product->old_price) && (float) $product->old_price > (float) $product->price);
                                    $canAddToCart = false;
                                } else {
                                    $hot = false;
                                    $sale = filled($product->old_price) && (float) $product->old_price > (float) $product->price;
                                    $canAddToCart = true;
                                }
                            @endphp
                            @include('tenant.partials.homev1.product-collection', [
                                'product' => $product,
                                'columnClass' => 'col-lg-3 col-md-4 col-sm-6 col-xs-12',
                                'sale' => $sale,
                                'hot' => $hot,
                                'canAddToCart' => $canAddToCart,
                            ])
                        @empty
                            <div class="col-xs-12 tenant-catalog__empty">
                                <p>{{ __('storefront.catalog.no_results') }}</p>
                                <a href="{{ route('tenant.home') }}">{{ __('storefront.catalog.clear_filters') }}</a>
                            </div>
                        @endforelse
                    </div>
                </figure>
            </div>

            <div class="row">
                @include('tenant.partials.homev1.catalog-pagination')
            </div>
        </div>
    </div>
</div>
</main>

@push('scripts')
    <script src="/js/function-catalog.js"></script>
@endpush
