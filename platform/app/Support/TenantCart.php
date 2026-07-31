<?php

namespace App\Support;

use App\Models\Product;

final class TenantCart
{
    public static function sessionKey(int|string $tenantId): string
    {
        return 'cart.'.$tenantId;
    }

    /**
     * @return array<int, int>
     */
    public static function read(int|string $tenantId): array
    {
        $cart = session(self::sessionKey($tenantId), []);

        return is_array($cart) ? $cart : [];
    }

    /**
     * @param  array<int, int>  $cart
     */
    public static function write(int|string $tenantId, array $cart): void
    {
        session([self::sessionKey($tenantId) => $cart]);
    }

    public static function clear(int|string $tenantId): void
    {
        session()->forget(self::sessionKey($tenantId));
    }

    /**
     * @return array{
     *     cartItems: list<array{product: Product, quantity: int, unit_price: float, line_total: float}>,
     *     cartCount: int,
     *     subtotal: float
     * }
     */
    public static function present(int|string $tenantId, int|string $tenantKeyForProducts): array
    {
        $rawCart = self::read($tenantId);
        $productIds = array_keys($rawCart);

        if ($productIds === []) {
            return [
                'cartItems' => [],
                'cartCount' => 0,
                'subtotal' => 0.0,
            ];
        }

        $products = Product::query()
            ->where('tenant_id', $tenantKeyForProducts)
            ->whereIn('id', $productIds)
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $items = [];
        $subtotal = 0.0;
        $totalQuantity = 0;

        foreach ($rawCart as $productId => $quantity) {
            $product = $products->get((int) $productId);
            if (! $product) {
                continue;
            }

            $qty = max(1, (int) $quantity);
            $unitPrice = (float) $product->price;
            $lineTotal = $unitPrice * $qty;

            $items[] = [
                'product' => $product,
                'quantity' => $qty,
                'line_total' => $lineTotal,
                'unit_price' => $unitPrice,
            ];

            $subtotal += $lineTotal;
            $totalQuantity += $qty;
        }

        return [
            'cartItems' => $items,
            'cartCount' => $totalQuantity,
            'subtotal' => $subtotal,
        ];
    }

    public static function deliveryFee(mixed $tenant): float
    {
        $override = data_get($tenant, 'data.checkout.delivery_fee');
        if ($override !== null && $override !== '') {
            return (float) $override;
        }

        return (float) config('storefront.delivery_fee', 0);
    }
}
