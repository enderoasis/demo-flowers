@include('tenant.layouts.homev1.head', ['title' => __('storefront.cart_page.title') . ' - ' . $tenant->name])
@include('tenant.layouts.homev1.header')

<main class="tenant-main">
    <div class="container cart-page-section">
        <h1>{{ __('storefront.cart_page.title') }}</h1>
        <p>{{ __('storefront.cart_page.subtitle') }}</p>
        @if(session('status'))
            <div class="tenant-alert">{{ session('status') }}</div>
        @endif

        @if(empty($cartItems))
            <div class="cart-empty">
                <h3>{{ __('storefront.cart_page.empty_title') }}</h3>
                <p>{{ __('storefront.cart_page.empty_text') }}</p>
                <a href="{{ route('tenant.home') }}" class="tenant-btn">{{ __('storefront.cart_page.continue_shopping') }}</a>
            </div>
        @else
            <div class="cart-grid">
                <div class="cart-list">
                    @foreach($cartItems as $item)
                        @php($product = $item['product'])
                        <div class="cart-item">
                            <div class="cart-item-image">
                                <img src="{{ $product->display_image_url }}" alt="{{ $product->name }}">
                            </div>
                            <div class="cart-item-content">
                                <h4>{{ $product->name }}</h4>
                                <p class="cart-item-price">{{ number_format($item['unit_price'], 0, '.', ' ') }} ₸</p>

                                <form method="post" action="{{ route('tenant.cart.update') }}" class="cart-actions-inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <label for="qty-{{ $product->id }}">{{ __('storefront.cart_page.quantity') }}</label>
                                    <input id="qty-{{ $product->id }}" type="number" name="quantity" min="0" max="99" value="{{ $item['quantity'] }}" class="form-control">
                                    <button type="submit" class="tenant-btn tenant-btn-secondary">{{ __('storefront.cart_page.update') }}</button>
                                </form>

                                <form method="post" action="{{ route('tenant.cart.remove') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="tenant-link-btn">{{ __('storefront.cart_page.remove') }}</button>
                                </form>
                            </div>
                            <div class="cart-item-total">
                                {{ number_format($item['line_total'], 0, '.', ' ') }} ₸
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="cart-summary">
                    <h3>{{ __('storefront.cart_page.summary') }}</h3>
                    <div class="cart-summary-row">
                        <span>{{ __('storefront.cart_page.items_count') }}</span>
                        <strong>{{ $cartCount }}</strong>
                    </div>
                    <div class="cart-summary-row cart-summary-total">
                        <span>{{ __('storefront.cart_page.total') }}</span>
                        <strong>{{ number_format($cartTotal, 0, '.', ' ') }} ₸</strong>
                    </div>
                    <p class="cart-summary-note">
                        {{ __('storefront.cart_page.demo_note') }}
                    </p>
                    <a href="{{ route('tenant.checkout.show') }}" class="tenant-btn tenant-btn--block" style="margin-bottom:10px;">{{ __('storefront.cart_page.to_checkout') }}</a>
                    <a href="{{ route('tenant.home') }}" class="tenant-btn tenant-btn-secondary">{{ __('storefront.cart_page.continue_shopping') }}</a>
                </aside>
            </div>
        @endif
    </div>
</main>

@include('tenant.layouts.homev1.footer')
