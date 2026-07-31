<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\TenantCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $tenant = tenant();
        $cart = TenantCart::present($tenant->id, $tenant->id);

        return view('tenant.cart', [
            'tenant' => $tenant,
            'cartItems' => $cart['cartItems'],
            'cartTotal' => $cart['subtotal'],
            'cartCount' => $cart['cartCount'],
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $tenant = tenant();
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'redirect' => ['nullable', 'string', 'max:40'],
        ]);

        $product = Product::query()
            ->where('tenant_id', $tenant->id)
            ->where('is_active', true)
            ->whereKey((int) $validated['product_id'])
            ->firstOrFail();

        $qty = (int) ($validated['quantity'] ?? 1);
        $cart = TenantCart::read($tenant->id);
        $current = (int) ($cart[$product->id] ?? 0);
        $cart[$product->id] = min(99, $current + $qty);
        TenantCart::write($tenant->id, $cart);

        $flash = ['status' => __('storefront.flash.cart_added', ['name' => $product->name])];

        if (($validated['redirect'] ?? '') === 'checkout') {
            return redirect()->route('tenant.checkout.show')->with($flash);
        }

        return back()->with($flash);
    }

    public function update(Request $request): RedirectResponse
    {
        $tenant = tenant();
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart = TenantCart::read($tenant->id);
        $productId = (int) $validated['product_id'];
        $qty = (int) $validated['quantity'];

        if ($qty <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $qty;
        }

        TenantCart::write($tenant->id, $cart);

        return back()->with('status', __('storefront.flash.cart_updated'));
    }

    public function remove(Request $request): RedirectResponse
    {
        $tenant = tenant();
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $cart = TenantCart::read($tenant->id);
        unset($cart[(int) $validated['product_id']]);
        TenantCart::write($tenant->id, $cart);

        return back()->with('status', __('storefront.flash.cart_removed'));
    }
}
