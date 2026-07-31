<?php

namespace App\Filament\Tenant\Pages;

use App\Models\Order;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;

class Customers extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'Клиенты';

    protected static ?string $title = 'Клиенты';

    protected static ?int $navigationSort = 5;

    protected string $view = 'filament.tenant.pages.customers';

    public static function canAccess(): bool
    {
        return tenant() !== null;
    }

    /**
     * @return Collection<int, object>
     */
    public function getCustomersProperty(): Collection
    {
        $tenant = tenant();
        if (! $tenant) {
            return collect();
        }

        return Order::query()
            ->where('tenant_id', $tenant->getTenantKey())
            ->selectRaw('customer_phone, MAX(customer_name) as customer_name, COUNT(*) as orders_count, SUM(CASE WHEN final_total > 0 THEN final_total ELSE total_price END) as total_spent, MAX(ordered_at) as last_order_at')
            ->groupBy('customer_phone')
            ->orderByDesc('last_order_at')
            ->get();
    }
}
