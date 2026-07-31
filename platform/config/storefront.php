<?php

return [
    'default_layout' => env('STOREFRONT_LAYOUT', 'homev1'),
    'default_locale' => env('STOREFRONT_DEFAULT_LOCALE', 'ru'),
    'fallback_locale' => env('STOREFRONT_FALLBACK_LOCALE', 'ru'),
    'supported_locales' => ['ru', 'kk'],

    'delivery_fee' => (int) env('STOREFRONT_DELIVERY_FEE', 6025),

    'catalog_per_page' => (int) env('STOREFRONT_CATALOG_PER_PAGE', 12),
];
