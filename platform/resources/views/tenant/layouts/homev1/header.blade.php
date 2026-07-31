@php
    use App\Models\Product;

    $cartCountValue = (int) ($cartCount ?? 0);
    $tenantEmail = data_get($tenant, 'data.contacts.email', $tenant->phone . '@example.com');

    $rawCart = session('cart.' . $tenant->id, []);
    $rawCart = is_array($rawCart) ? $rawCart : [];
    $cartPreviewProducts = collect();
    $cartPreviewItems = [];
    $cartPreviewTotal = 0.0;

    if ($rawCart !== []) {
        $cartPreviewProducts = Product::query()
            ->where('tenant_id', $tenant->id)
            ->whereIn('id', array_keys($rawCart))
            ->get()
            ->keyBy('id');

        foreach ($rawCart as $productId => $quantity) {
            $product = $cartPreviewProducts->get((int) $productId);
            if (! $product) {
                continue;
            }

            $qty = max(1, (int) $quantity);
            $lineTotal = (float) $product->price * $qty;
            $cartPreviewItems[] = [
                'product' => $product,
                'quantity' => $qty,
                'line_total' => $lineTotal,
            ];
            $cartPreviewTotal += $lineTotal;
        }
    }
@endphp

<header class="navbar-fixed-top pos-header tenant-header-boutique" id="header-v1">
    @include('tenant.partials.homev1.header-top-bar')

    <div class="tenant-header-boutique__main">
        <div class="tenant-header-boutique__inner">
            <div class="navbar-header mobile-menu tenant-header-boutique__menu-toggle-wrap">
                <button type="button" class="navbar-toggle tenant-header-boutique__menu-toggle" aria-label="{{ __('storefront.nav.menu') }}">
                    <i class="fas fa-bars" aria-hidden="true"></i>
                </button>
            </div>

            <div class="tenant-header-boutique__brand">
                @include('tenant.partials.header-brand')
            </div>

            <nav class="tenant-header-boutique__nav" aria-label="{{ __('storefront.nav.main') }}">
                @include('tenant.partials.homev1.header-nav-links')
            </nav>

            <div class="tenant-header-boutique__actions">
                <button type="button" class="tenant-header-boutique__icon-btn" id="input-search" aria-label="{{ __('storefront.search.title') }}">
                    <i class="fas fa-search" aria-hidden="true"></i>
                </button>
                <a href="{{ route('tenant.contact') }}" class="tenant-header-boutique__icon-btn tenant-header-boutique__account-btn" aria-label="{{ __('storefront.nav.account') }}">
                    <i class="far fa-user" aria-hidden="true"></i>
                </a>
                <div class="dropdown tenant-header-boutique__cart cart-menu" data-cart-count="{{ $cartCountValue }}">
                    <a href="{{ route('tenant.cart.index') }}" class="tenant-header-boutique__icon-btn dropdown-toggle" data-toggle="dropdown" aria-label="{{ __('storefront.nav.cart') }}">
                        <i class="fas fa-shopping-bag" aria-hidden="true"></i>
                    </a>
                    <div class="dropdown-menu tenant-header-boutique__cart-menu">
                        @forelse($cartPreviewItems as $item)
                            <div class="cart-1">
                                <div class="img-cart"><img src="{{ $item['product']->display_image_url }}" class="img-responsive" alt="{{ $item['product']->name }}"></div>
                                <div class="info-cart">
                                    <h1>{{ $item['product']->name }}</h1>
                                    <span class="number">x{{ $item['quantity'] }}</span>
                                    <span class="prince-cart">{{ number_format($item['line_total'], 0, '.', ' ') }} ₸</span>
                                </div>
                            </div>
                        @empty
                            <div class="cart-1">
                                <div class="info-cart">
                                    <h1>{{ __('storefront.cart_dropdown.empty') }}</h1>
                                </div>
                            </div>
                        @endforelse
                        <div class="total">
                            <span>{{ __('storefront.cart_dropdown.total') }}</span>
                            <span>{{ number_format($cartPreviewTotal, 0, '.', ' ') }} ₸</span>
                        </div>
                        <div id="div-cart-menu">
                            <a href="{{ route('tenant.home') }}#showcase-2">{{ __('storefront.cart_dropdown.to_catalog') }}</a>
                            <a href="{{ route('tenant.cart.index') }}" class="check">{{ __('storefront.cart_dropdown.to_cart') }}</a>
                            @if($cartPreviewItems !== [])
                                <a href="{{ route('tenant.checkout.show') }}" class="check tenant-cart-dropdown-checkout">{{ __('storefront.cart_dropdown.to_checkout') }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="collapse navbar-collapse tenant-header-boutique__drawer" id="myNavbar">
        <button type="button" class="tenant-header-boutique__drawer-close" id="btn-close-menu" aria-label="{{ __('storefront.nav.close') }}">
            <i class="far fa-times-circle" aria-hidden="true"></i>
        </button>
        <form class="form-group form-search-mobile tenant-header-boutique__drawer-search">
            <input type="text" name="search" placeholder="{{ __('storefront.search.mobile_placeholder') }}" class="form-control">
            <button type="submit"><img src="/img/Search.png" alt="" class="img-responsive"></button>
        </form>
        <nav class="tenant-header-boutique__drawer-nav" aria-label="{{ __('storefront.nav.main') }}">
            @include('tenant.partials.homev1.header-nav-links')
        </nav>
        <a href="{{ route('tenant.cart.index') }}" class="tenant-header-boutique__drawer-cart-link">
            <i class="fas fa-shopping-bag" aria-hidden="true"></i> {{ __('storefront.nav.cart') }}
        </a>
        <div class="tenant-header-boutique__drawer-locale dropdown tenant-locale-dropdown tenant-locale-switcher-menu">
            @include('tenant.partials.homev1.locale-switcher', ['variant' => 'drawer'])
        </div>
        <div class="tenant-header-boutique__drawer-contact">
            <p><strong>P:</strong> {{ $tenant->phone }}</p>
            <p><strong>E:</strong> {{ $tenantEmail }}</p>
        </div>
    </div>
</header>
