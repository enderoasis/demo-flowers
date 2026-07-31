<?php

declare(strict_types=1);

use App\Http\Controllers\Tenant\CartController;
use App\Http\Controllers\Tenant\CheckoutController;
use App\Http\Controllers\Tenant\LocaleController;
use App\Http\Controllers\Tenant\StorefrontController;
use App\Http\Middleware\SetStorefrontLocale;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Storefront + cart/checkout. Admin UI is served by the Filament tenant panel
| at /admin (see TenantPanelProvider).
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
    SetStorefrontLocale::class,
])->group(function () {
    Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('tenant.locale.switch');
    Route::get('/', [StorefrontController::class, 'home'])->name('tenant.home');
    Route::get('/product/{slug}', [StorefrontController::class, 'product'])->name('tenant.product.show');
    Route::get('/about', fn () => redirect()->route('tenant.contact'));
    Route::get('/delivery', [StorefrontController::class, 'delivery'])->name('tenant.delivery');
    Route::get('/contact', [StorefrontController::class, 'contact'])->name('tenant.contact');
    Route::get('/payment', [StorefrontController::class, 'payment'])->name('tenant.payment');
    Route::get('/robots.txt', [StorefrontController::class, 'robots'])->name('tenant.robots');
    Route::get('/sitemap.xml', [StorefrontController::class, 'sitemap'])->name('tenant.sitemap');
    Route::get('/cart', [CartController::class, 'index'])->name('tenant.cart.index');
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('tenant.checkout.show');
    Route::post('/cart/add', [CartController::class, 'add'])->name('tenant.cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('tenant.cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('tenant.cart.remove');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('tenant.checkout.store');
});
