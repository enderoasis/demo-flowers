<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\TenantPageView;
use App\Support\CityLocalizer;
use App\Support\KzPhone;
use App\Support\TenantCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(): View|RedirectResponse
    {
        $tenant = tenant();
        $cart = TenantCart::present($tenant->id, $tenant->id);

        if ($cart['cartItems'] === []) {
            return redirect()
                ->route('tenant.cart.index')
                ->with('status', __('storefront.checkout.empty_cart'));
        }

        $this->trackPageView($tenant->id, '/checkout');

        $deliveryFee = TenantCart::deliveryFee($tenant);
        $grandTotal = $cart['subtotal'] + $deliveryFee;

        return view('tenant.checkout', [
            'tenant' => $tenant,
            'catalogCity' => CityLocalizer::localize($tenant->city),
            'cartItems' => $cart['cartItems'],
            'cartCount' => $cart['cartCount'],
            'subtotal' => $cart['subtotal'],
            'deliveryFee' => $deliveryFee,
            'grandTotal' => $grandTotal,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tenant = tenant();
        $cart = TenantCart::present($tenant->id, $tenant->id);

        if ($cart['cartItems'] === []) {
            return redirect()
                ->route('tenant.cart.index')
                ->with('status', __('storefront.checkout.empty_cart'));
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:60'],
            'delivery_address' => ['required', 'string', 'max:255'],
            'delivery_date' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:600'],
        ]);

        if (! KzPhone::isComplete($validated['customer_phone'])) {
            return back()
                ->withErrors(['customer_phone' => __('storefront.checkout.phone_invalid')])
                ->withInput();
        }

        $validated['customer_phone'] = KzPhone::format($validated['customer_phone']);

        foreach ($cart['cartItems'] as $item) {
            if (! $item['product']->hasStockFor($item['quantity'])) {
                return back()
                    ->withInput()
                    ->with('status', __('storefront.flash.insufficient_stock'));
            }
        }

        $deliveryFee = TenantCart::deliveryFee($tenant);
        $subtotal = $cart['subtotal'];
        $grandTotal = $subtotal + $deliveryFee;

        $deliveryDate = $validated['delivery_date'];
        $notesBase = trim((string) ($validated['notes'] ?? ''));
        $orderNotes = __('storefront.checkout.order_note_delivery_date', ['date' => $deliveryDate]);
        if ($notesBase !== '') {
            $orderNotes .= "\n".$notesBase;
        }

        $orderIds = [];

        DB::transaction(function () use ($tenant, $cart, $validated, $deliveryFee, $orderNotes, &$orderIds) {
            $isFirstLine = true;

            foreach ($cart['cartItems'] as $item) {
                $product = $item['product'];
                $quantity = $item['quantity'];
                $lineTotal = $item['line_total'];
                // Delivery fee is stored on the first order row only (schema has no order-level header).
                $finalTotal = $lineTotal + ($isFirstLine ? $deliveryFee : 0.0);

                $order = Order::create([
                    'tenant_id' => $tenant->id,
                    'product_id' => $product->id,
                    'status' => 'new',
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'delivery_method' => 'courier',
                    'payment_method' => 'whatsapp',
                    'delivery_address' => $validated['delivery_address'],
                    'coupon_code' => null,
                    'quantity' => $quantity,
                    'unit_price' => $item['unit_price'],
                    'total_price' => $lineTotal,
                    'discount_amount' => 0,
                    'final_total' => $finalTotal,
                    'notes' => $orderNotes,
                    'ordered_at' => now(),
                ]);

                $orderIds[] = $order->id;
                $product->decrementStockIfTracked($quantity);
                $isFirstLine = false;
            }
        });

        TenantCart::clear($tenant->id);

        $message = __('storefront.checkout.whatsapp_intro', ['shop' => $tenant->name])."\n";
        $message .= __('storefront.checkout.whatsapp_orders', ['ids' => implode(', ', $orderIds)])."\n\n";

        foreach ($cart['cartItems'] as $item) {
            $message .= '• '.$item['product']->name
                .' × '.$item['quantity']
                .' — '.number_format($item['line_total'], 0, '.', ' ')." ₸\n";
        }

        $message .= "\n".__('storefront.checkout.subtotal').': '.number_format($subtotal, 0, '.', ' ')." ₸\n";
        $message .= __('storefront.checkout.delivery_fee').': '.number_format($deliveryFee, 0, '.', ' ')." ₸\n";
        $message .= __('storefront.checkout.grand_total').': '.number_format($grandTotal, 0, '.', ' ')." ₸\n\n";
        $message .= __('storefront.checkout.whatsapp_customer', [
            'name' => $validated['customer_name'],
            'phone' => $validated['customer_phone'],
        ])."\n";
        $message .= __('storefront.checkout.delivery_address').': '.$validated['delivery_address']."\n";
        $message .= __('storefront.checkout.delivery_date').': '.$deliveryDate;

        if ($notesBase !== '') {
            $message .= "\n".__('storefront.checkout.notes').': '.$notesBase;
        }

        $tenantPhone = preg_replace('/\D+/', '', (string) data_get($tenant, 'data.contacts.whatsapp', $tenant->phone ?? ''));

        if ($tenantPhone !== '') {
            return redirect()->away('https://wa.me/'.$tenantPhone.'?text='.urlencode($message));
        }

        return redirect()
            ->route('tenant.home')
            ->with('status', __('storefront.flash.checkout_saved'));
    }

    private function trackPageView(int|string $tenantId, string $path): void
    {
        $date = now()->toDateString();

        $record = TenantPageView::query()->firstOrCreate([
            'tenant_id' => $tenantId,
            'path' => $path,
            'view_date' => $date,
        ], [
            'views' => 0,
        ]);

        $record->increment('views');
    }
}
