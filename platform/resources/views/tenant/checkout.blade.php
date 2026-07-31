@include('tenant.layouts.homev1.head', ['title' => __('storefront.checkout.title') . ' - ' . $tenant->name])
@include('tenant.layouts.homev1.header')

@php
    $checkoutToday = now()->timezone(config('app.timezone'))->format('Y-m-d');
    $deliveryDateValue = old('delivery_date', $checkoutToday);
@endphp

<main class="tenant-main tenant-checkout">
    <div class="container tenant-checkout__container">
        <h1 class="tenant-checkout__title">{{ __('storefront.checkout.title') }}</h1>
        <p class="tenant-checkout__lead">{{ __('storefront.checkout.subtitle', ['city' => $catalogCity]) }}</p>

        @if(session('status'))
            <div class="tenant-alert">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="tenant-alert tenant-alert--error">
                <ul class="tenant-checkout__errors">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="post" action="{{ route('tenant.checkout.store') }}" class="tenant-checkout__form">
            @csrf
            <div class="row">
                <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
                    <div class="tenant-checkout__panel">
                        <div class="tenant-checkout__field">
                            <label for="checkout-city">{{ __('storefront.checkout.city') }}</label>
                            <input id="checkout-city" type="text" class="form-control" value="{{ $catalogCity }}" readonly>
                        </div>
                        <div class="tenant-checkout__field">
                            <label for="customer_name">{{ __('storefront.checkout.customer_name') }} <span class="tenant-checkout__req">*</span></label>
                            <input id="customer_name" type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" required maxlength="120">
                        </div>
                        <div class="tenant-checkout__field">
                            <label for="customer_phone">{{ __('storefront.checkout.customer_phone') }} <span class="tenant-checkout__req">*</span></label>
                            @php
                                $checkoutPhone = old('customer_phone');
                                $checkoutPhone = filled($checkoutPhone) ? \App\Support\KzPhone::format($checkoutPhone) : '';
                            @endphp
                            <input
                                id="customer_phone"
                                type="tel"
                                name="customer_phone"
                                class="form-control tenant-checkout__phone"
                                value="{{ $checkoutPhone }}"
                                placeholder="{{ __('storefront.checkout.phone_placeholder') }}"
                                data-phone-mask-kz
                                required
                                maxlength="18"
                                autocomplete="tel"
                            >
                        </div>
                        <div class="tenant-checkout__field">
                            <label for="delivery_address">{{ __('storefront.checkout.delivery_address') }} <span class="tenant-checkout__req">*</span></label>
                            <input id="delivery_address" type="text" name="delivery_address" class="form-control" value="{{ old('delivery_address') }}" required maxlength="255">
                        </div>
                        <div class="tenant-checkout__field">
                            <label for="delivery_date">{{ __('storefront.checkout.delivery_date') }} <span class="tenant-checkout__req">*</span></label>
                            <input
                                id="delivery_date"
                                type="date"
                                name="delivery_date"
                                class="form-control"
                                value="{{ $deliveryDateValue }}"
                                min="{{ $checkoutToday }}"
                                lang="{{ app()->getLocale() }}"
                                data-checkout-date
                                required
                            >
                        </div>
                        <div class="tenant-checkout__field">
                            <label for="notes">{{ __('storefront.checkout.notes') }}</label>
                            <textarea id="notes" name="notes" class="form-control" rows="3" maxlength="600">{{ old('notes') }}</textarea>
                        </div>
                        <p class="tenant-checkout__hint">{{ __('storefront.checkout.whatsapp_hint') }}</p>
                    </div>
                </div>

                <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
                    <aside class="tenant-checkout__summary">
                        <h2 class="tenant-checkout__summary-title">{{ __('storefront.checkout.summary') }}</h2>
                        <ul class="tenant-checkout__lines">
                            @foreach($cartItems as $item)
                                @php($product = $item['product'])
                                <li class="tenant-checkout__line">
                                    <div class="tenant-checkout__line-thumb">
                                        <img src="{{ $product->display_image_url }}" alt="{{ $product->name }}" loading="lazy">
                                    </div>
                                    <div class="tenant-checkout__line-body">
                                        <span class="tenant-checkout__line-name">{{ $product->name }}</span>
                                        <span class="tenant-checkout__line-meta">{{ $item['quantity'] }} × {{ number_format($item['unit_price'], 0, '.', ' ') }} ₸</span>
                                    </div>
                                    <div class="tenant-checkout__line-total">
                                        {{ number_format($item['line_total'], 0, '.', ' ') }} ₸
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        <div class="tenant-checkout__totals">
                            <div class="tenant-checkout__total-row">
                                <span>{{ __('storefront.checkout.subtotal') }}</span>
                                <strong>{{ number_format($subtotal, 0, '.', ' ') }} ₸</strong>
                            </div>
                            <div class="tenant-checkout__total-row">
                                <span>{{ __('storefront.checkout.delivery_fee') }}</span>
                                <strong>{{ number_format($deliveryFee, 0, '.', ' ') }} ₸</strong>
                            </div>
                            <div class="tenant-checkout__total-row tenant-checkout__total-row--grand">
                                <span>{{ __('storefront.checkout.grand_total') }}</span>
                                <strong>{{ number_format($grandTotal, 0, '.', ' ') }} ₸</strong>
                            </div>
                        </div>
                        <button type="submit" class="tenant-btn tenant-btn--block tenant-checkout__submit">
                            {{ __('storefront.checkout.submit') }}
                        </button>
                        <a href="{{ route('tenant.cart.index') }}" class="tenant-checkout__back-cart">{{ __('storefront.nav.cart') }}</a>
                    </aside>
                </div>
            </div>
        </form>
    </div>
</main>

@push('scripts')
<script src="/js/function-phone-mask.js"></script>
<script src="/js/function-checkout-date.js"></script>
@endpush

@include('tenant.layouts.homev1.footer')
