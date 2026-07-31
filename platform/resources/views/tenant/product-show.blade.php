@include('tenant.layouts.homev1.head', [
    'title' => $product->name . ' - ' . $tenant->name,
    'bodyClass' => 'tenant-page-product',
])
@include('tenant.layouts.homev1.header')

@php
    use App\Support\CityLocalizer;

    $catalogCity = CityLocalizer::localize($tenant->city);
    $sale = filled($product->old_price) && (float) $product->old_price > (float) $product->price;
    $canAddToCart = ! $isDemo && $product->exists && $product->id;
@endphp

<main class="tenant-main tenant-product-show">
    <div class="container">
        <nav class="tenant-product-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('tenant.home') }}">{{ __('storefront.nav.home') }}</a>
            <span class="tenant-product-breadcrumb__sep" aria-hidden="true">/</span>
            <a href="{{ route('tenant.home') }}#showcase-2">{{ __('storefront.product.breadcrumb_catalog', ['city' => $catalogCity]) }}</a>
            <span class="tenant-product-breadcrumb__sep" aria-hidden="true">/</span>
            <span class="tenant-product-breadcrumb__current">{{ $product->name }}</span>
        </nav>

        <div class="row tenant-product-show__layout">
            <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12 tenant-product-show__gallery">
                <div class="tenant-product-show__gallery-card product-card-slider--detail-wrap">
                    @if($sale)
                        <figure class="sale product-image-collec__figure">
                            @include('tenant.partials.homev1.product-card-slider', [
                                'images' => $product->detail_gallery_image_urls,
                                'alt' => $product->name,
                                'variant' => 'detail',
                            ])
                        </figure>
                    @else
                        <div class="product-image-collec__figure">
                            @include('tenant.partials.homev1.product-card-slider', [
                                'images' => $product->detail_gallery_image_urls,
                                'alt' => $product->name,
                                'variant' => 'detail',
                            ])
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12 tenant-product-show__panel">
                <h1 class="tenant-product-show__title">{{ $product->name }}</h1>

                <div class="tenant-product-show__price-block">
                    <div class="tenant-product-show__price">
                        {{ number_format((float) $product->price, 0, '.', ' ') }} ₸
                    </div>
                    @if($sale)
                        <div class="tenant-product-show__price-old">
                            {{ number_format((float) $product->old_price, 0, '.', ' ') }} ₸
                        </div>
                    @endif
                </div>

                <div class="tenant-product-show__delivery">
                    <span class="tenant-product-show__delivery-label">{{ __('storefront.product.delivery_line') }}</span>
                    <span class="tenant-product-show__delivery-note">{{ __('storefront.product.delivery_note', ['city' => $catalogCity]) }}</span>
                </div>

                @if(session('status'))
                    <div class="tenant-alert">{{ session('status') }}</div>
                @endif

                @if($canAddToCart)
                    <form method="post" action="{{ route('tenant.cart.add') }}" class="tenant-product-show__cart-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="redirect" value="checkout">
                        <button type="submit" class="tenant-btn tenant-btn--block tenant-product-show__add-btn">
                            {{ __('storefront.product.add_to_cart') }}
                        </button>
                    </form>
                @else
                    <p class="tenant-product-show__demo-hint">{{ __('storefront.product.demo_cart_hint') }}</p>
                    <a href="{{ route('tenant.home') }}#showcase-2" class="tenant-btn tenant-btn--block tenant-product-show__add-btn">
                        {{ __('storefront.catalog.shop_now') }}
                    </a>
                @endif

                @if(filled($product->description))
                    <div class="tenant-product-show__description">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                @endif

                <div class="tenant-product-show__quality">
                    <h2 class="tenant-product-show__quality-title">{{ __('storefront.product.quality_title') }}</h2>
                    <p>{{ __('storefront.product.quality_text') }}</p>
                </div>
            </div>
        </div>
    </div>
</main>

@include('tenant.layouts.homev1.footer')
