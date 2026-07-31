<x-filament-panels::page>
    <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-start">
                <thead class="bg-gray-50 dark:bg-white/5">
                    <tr>
                        <th class="px-4 py-3 font-medium">Клиент</th>
                        <th class="px-4 py-3 font-medium">Телефон</th>
                        <th class="px-4 py-3 font-medium">Заказов</th>
                        <th class="px-4 py-3 font-medium">Потрачено</th>
                        <th class="px-4 py-3 font-medium">Последний заказ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                    @forelse ($this->customers as $customer)
                        <tr>
                            <td class="px-4 py-3">{{ $customer->customer_name }}</td>
                            <td class="px-4 py-3">{{ $customer->customer_phone }}</td>
                            <td class="px-4 py-3">{{ $customer->orders_count }}</td>
                            <td class="px-4 py-3">{{ number_format((float) $customer->total_spent, 0, '.', ' ') }} ₸</td>
                            <td class="px-4 py-3">{{ $customer->last_order_at }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-gray-500">Клиентов пока нет.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>
