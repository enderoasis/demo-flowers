<x-filament-panels::page>
    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm text-gray-500">Заказы</div>
            <div class="mt-1 text-2xl font-semibold">{{ $this->ordersCount }}</div>
        </div>
        <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm text-gray-500">Выручка</div>
            <div class="mt-1 text-2xl font-semibold">{{ number_format($this->revenue, 0, '.', ' ') }} ₸</div>
        </div>
        <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm text-gray-500">Просмотры страниц</div>
            <div class="mt-1 text-2xl font-semibold">{{ $this->pageViewsTotal }}</div>
        </div>
    </div>

    <div class="mt-6 rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="border-b border-gray-200 px-4 py-3 font-medium dark:border-white/10">Топ страниц</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-white/5">
                    <tr>
                        <th class="px-4 py-3 text-start font-medium">Путь</th>
                        <th class="px-4 py-3 text-start font-medium">Просмотры</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                    @forelse ($this->topPages as $page)
                        <tr>
                            <td class="px-4 py-3">{{ $page->path }}</td>
                            <td class="px-4 py-3">{{ $page->total_views }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-4 py-6 text-gray-500">Нет данных за период.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>
