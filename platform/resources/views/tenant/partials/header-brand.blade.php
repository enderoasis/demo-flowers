@php
    $logoUrl = data_get($tenant, 'data.branding.logo_url');
    $shopName = $tenant->name;
@endphp

<a href="{{ route('tenant.home') }}" class="tenant-header-brand__link" aria-label="{{ $shopName }}">
    @if (filled($logoUrl))
        <img src="{{ $logoUrl }}" alt="{{ $shopName }}" class="tenant-header-brand__logo">
    @else
        <span class="tenant-header-brand__name">{{ $shopName }}</span>
    @endif
</a>
