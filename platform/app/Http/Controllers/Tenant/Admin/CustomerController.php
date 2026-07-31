<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class CustomerController extends Controller
{
    public function index()
    {
        $tenant = tenant();

        $customers = Order::query()
            ->where('tenant_id', $tenant->id)
            ->selectRaw('customer_phone, MAX(customer_name) as customer_name, COUNT(*) as orders_count, SUM(CASE WHEN final_total > 0 THEN final_total ELSE total_price END) as total_spent, MAX(ordered_at) as last_order_at')
            ->groupBy('customer_phone')
            ->orderByDesc('last_order_at')
            ->get();

        return view('tenant.admin.customers.index', compact('tenant', 'customers'));
    }
}
