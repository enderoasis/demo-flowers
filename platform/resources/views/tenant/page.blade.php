<main class="tenant-main">
    <div class="container tenant-page-section">
        <h1 class="tenant-page-title">{{ $title }}</h1>
        <p class="tenant-page-subtitle">{{ __('storefront.page.subtitle', ['name' => $tenant->name, 'city' => \App\Support\CityLocalizer::localize($tenant->city)]) }}</p>
        <article class="tenant-page-content">{{ $content }}</article>
    </div>
</main>
