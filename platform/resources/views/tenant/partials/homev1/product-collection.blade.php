@php
    $columnClass = $columnClass ?? 'col-lg-3 col-md-6 col-sm-6 col-xs-12';
    $showUrl = $showUrl ?? (filled($product->slug ?? null) ? route('tenant.product.show', $product->slug) : null);
    $canAddToCart = $canAddToCart ?? ($product->exists && $product->id);
    $hot = $hot ?? false;
    $sale = $sale ?? (filled($product->old_price) && (float) $product->old_price > (float) $product->price);
@endphp
<div class="{{ $columnClass }} product-collection">
    <div class="product-image-collec product-image-collec--card">
        @if($showUrl)
            <a href="{{ $showUrl }}" class="product-collection__media-link">
        @endif
        @if($hot)
            <figure class="hot product-image-collec__figure">
                @include('tenant.partials.homev1.product-card-slider', [
                    'images' => $product->gallery_image_urls,
                    'alt' => $product->name,
                ])
            </figure>
        @elseif($sale)
            <figure class="sale product-image-collec__figure">
                @include('tenant.partials.homev1.product-card-slider', [
                    'images' => $product->gallery_image_urls,
                    'alt' => $product->name,
                ])
            </figure>
        @else
            <div class="product-image-collec__figure">
                @include('tenant.partials.homev1.product-card-slider', [
                    'images' => $product->gallery_image_urls,
                    'alt' => $product->name,
                ])
            </div>
        @endif
        @if($showUrl)
            </a>
        @endif
        <div class="product-card-actions">
            @if($canAddToCart)
                <form method="post" action="{{ route('tenant.cart.add') }}" class="cart-add-inline product-card-actions__btn">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" title="{{ __('storefront.nav.cart') }}"><i class="fas fa-shopping-basket"></i></button>
                </form>
            @endif
            <span class="product-card-actions__btn product-card-actions__btn--muted" aria-hidden="true"><i class="far fa-heart"></i></span>
        </div>
    </div>
    <div class="product-title-collec">
        @if($showUrl)
            <h5><a href="{{ $showUrl }}">{{ $product->name }}</a></h5>
        @else
            <h5>{{ $product->name }}</h5>
        @endif
        <div class="prince">
            {{ number_format((float) $product->price, 0, '.', ' ') }} ₸
            @if($sale)
                <s class="strike">{{ number_format((float) $product->old_price, 0, '.', ' ') }} ₸</s>
            @endif
        </div>
    </div>
</div>
