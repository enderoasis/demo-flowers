@php($currentLocale = app()->getLocale())
@php($variant = $variant ?? 'default')
@php($toggleClass = 'tenant-locale-dropdown__toggle tenant-locale-dropdown__toggle--' . $variant)

<a
    href="#"
    class="dropdown-toggle {{ $toggleClass }}"
    data-toggle="dropdown"
    role="button"
    aria-haspopup="true"
    aria-expanded="false"
    aria-label="{{ __('storefront.nav.language') }}"
>
    {{ __('storefront.locale.' . $currentLocale) }}
    <span class="caret"></span>
</a>
<ul class="dropdown-menu tenant-locale-dropdown__menu tenant-locale-dropdown__menu--{{ $variant }}">
    <li class="{{ $currentLocale === 'ru' ? 'active' : '' }}">
        <a href="{{ route('tenant.locale.switch', 'ru') }}" hreflang="ru">{{ __('storefront.locale.ru') }}</a>
    </li>
    <li class="{{ $currentLocale === 'kk' ? 'active' : '' }}">
        <a href="{{ route('tenant.locale.switch', 'kk') }}" hreflang="kk">{{ __('storefront.locale.kk') }}</a>
    </li>
</ul>
