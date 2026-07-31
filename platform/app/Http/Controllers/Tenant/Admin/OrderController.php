<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        $tenant = tenant();

        $orders = Order::query()
            ->where('tenant_id', $tenant->id)
            ->with('product')
            ->latest('ordered_at')
            ->latest('id')
            ->get();

        return view('tenant.admin.orders.index', compact('tenant', 'orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $tenant = tenant();
        abort_unless((int) $order->tenant_id === (int) $tenant->id, 404);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['new', 'confirmed', 'in_progress', 'done', 'cancelled'])],
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with('status', "Статус заказа #{$order->id} обновлен.");
    }
}
