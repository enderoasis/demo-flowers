<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\TenantPageView;

class AnalyticsController extends Controller
{
    public function index()
    {
        $tenant = tenant();
        $from = now()->subDays(30)->startOfDay();

        $ordersCount = Order::query()
            ->where('tenant_id', $tenant->id)
            ->where('ordered_at', '>=', $from)
            ->count();

        $revenue = (float) Order::query()
            ->where('tenant_id', $tenant->id)
            ->where('ordered_at', '>=', $from)
            ->sum('total_price');

        $pageViewsTotal = (int) TenantPageView::query()
            ->where('tenant_id', $tenant->id)
            ->where('view_date', '>=', $from->toDateString())
            ->sum('views');

        $topPages = TenantPageView::query()
            ->where('tenant_id', $tenant->id)
            ->where('view_date', '>=', $from->toDateString())
            ->selectRaw('path, SUM(views) as total_views')
            ->groupBy('path')
            ->orderByDesc('total_views')
            ->limit(10)
            ->get();

        return view('tenant.admin.analytics.index', compact(
            'tenant',
            'ordersCount',
            'revenue',
            'pageViewsTotal',
            'topPages'
        ));
    }
}
