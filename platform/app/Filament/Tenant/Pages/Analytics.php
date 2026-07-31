<?php

namespace App\Filament\Tenant\Pages;

use App\Models\Order;
use App\Models\TenantPageView;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;

class Analytics extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Аналитика';

    protected static ?string $title = 'Аналитика (30 дней)';

    protected static ?int $navigationSort = 6;

    protected string $view = 'filament.tenant.pages.analytics';

    public static function canAccess(): bool
    {
        return tenant() !== null;
    }

    public function getOrdersCountProperty(): int
    {
        $tenant = tenant();
        if (! $tenant) {
            return 0;
        }

        return Order::query()
            ->where('tenant_id', $tenant->getTenantKey())
            ->where('ordered_at', '>=', now()->subDays(30)->startOfDay())
            ->count();
    }

    public function getRevenueProperty(): float
    {
        $tenant = tenant();
        if (! $tenant) {
            return 0.0;
        }

        return (float) Order::query()
            ->where('tenant_id', $tenant->getTenantKey())
            ->where('ordered_at', '>=', now()->subDays(30)->startOfDay())
            ->sum('total_price');
    }

    public function getPageViewsTotalProperty(): int
    {
        $tenant = tenant();
        if (! $tenant) {
            return 0;
        }

        return (int) TenantPageView::query()
            ->where('tenant_id', $tenant->getTenantKey())
            ->where('view_date', '>=', now()->subDays(30)->toDateString())
            ->sum('views');
    }

    /**
     * @return Collection<int, object>
     */
    public function getTopPagesProperty(): Collection
    {
        $tenant = tenant();
        if (! $tenant) {
            return collect();
        }

        return TenantPageView::query()
            ->where('tenant_id', $tenant->getTenantKey())
            ->where('view_date', '>=', now()->subDays(30)->toDateString())
            ->selectRaw('path, SUM(views) as total_views')
            ->groupBy('path')
            ->orderByDesc('total_views')
            ->limit(10)
            ->get();
    }
}
