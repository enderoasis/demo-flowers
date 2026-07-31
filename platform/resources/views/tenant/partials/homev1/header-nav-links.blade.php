@php
    $pageKey = $pageKey ?? '';
    $isCatalogView = request()->routeIs('tenant.home')
        && request()->hasAny(['category', 'q', 'sort', 'per_page']);
    $isHome = request()->routeIs('tenant.home') && ! $isCatalogView;
@endphp
<ul class="tenant-header-boutique__nav-list">
    <li class="tenant-header-boutique__nav-item{{ $isHome ? ' is-active' : '' }}">
        <a href="{{ route('tenant.home') }}">{{ __('storefront.nav.home') }}</a>
    </li>
    <li class="tenant-header-boutique__nav-item{{ $isCatalogView ? ' is-active' : '' }}">
        <a href="{{ route('tenant.home') }}#showcase-2">{{ __('storefront.nav.catalog') }}</a>
    </li>
    <li class="tenant-header-boutique__nav-item{{ $pageKey === 'delivery' ? ' is-active' : '' }}">
        <a href="{{ route('tenant.delivery') }}">{{ __('storefront.nav.delivery') }}</a>
    </li>
    <li class="tenant-header-boutique__nav-item{{ $pageKey === 'payment' ? ' is-active' : '' }}">
        <a href="{{ route('tenant.payment') }}">{{ __('storefront.nav.payment') }}</a>
    </li>
    <li class="tenant-header-boutique__nav-item{{ $pageKey === 'contact' ? ' is-active' : '' }}">
        <a href="{{ route('tenant.contact') }}">{{ __('storefront.nav.contacts') }}</a>
    </li>
</ul>
