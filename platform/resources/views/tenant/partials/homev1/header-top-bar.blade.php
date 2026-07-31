@php
    $waNumber = preg_replace('/\D+/', '', (string) data_get($tenant, 'data.contacts.whatsapp', $tenant->phone));
    $waText = urlencode(__('storefront.whatsapp.prefill', ['name' => $tenant->name]));
    $phoneDigits = preg_replace('/\D+/', '', (string) $tenant->phone);
@endphp
<div class="tenant-header-boutique__top">
    <div class="tenant-header-boutique__inner tenant-header-boutique__inner--top">
        <div class="tenant-header-boutique__top-start">
            @if(filled($tenant->phone))
                <a href="tel:{{ $phoneDigits }}" class="tenant-header-boutique__top-link tenant-header-boutique__top-phone">
                    <i class="fas fa-phone-alt" aria-hidden="true"></i>
                    <span>{{ $tenant->phone }}</span>
                </a>
            @endif
            @if($waNumber !== '')
                <a href="https://api.whatsapp.com/send?phone={{ $waNumber }}&text={{ $waText }}"
                   class="tenant-header-boutique__top-link tenant-header-boutique__top-whatsapp"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    <span>{{ __('storefront.top_bar.whatsapp') }}</span>
                </a>
            @endif
        </div>
        <p class="tenant-header-boutique__top-delivery">
            {{ __('storefront.top_bar.delivery_city', ['city' => $tenant->city]) }}
        </p>
        <div class="tenant-header-boutique__top-locale dropdown tenant-locale-dropdown">
            @include('tenant.partials.homev1.locale-switcher', ['variant' => 'top'])
        </div>
    </div>
</div>
