@extends('tenant.admin.layout')

@section('content')
    <h3>Базовая аналитика (последние 30 дней)</h3>

    <div class="grid2" style="margin-bottom:14px;">
        <div style="border:1px solid #ececf1;border-radius:8px;padding:12px;">
            <div style="font-size:12px;color:#666;">Заказы</div>
            <div style="font-size:28px;font-weight:700;">{{ $ordersCount }}</div>
        </div>
        <div style="border:1px solid #ececf1;border-radius:8px;padding:12px;">
            <div style="font-size:12px;color:#666;">Оборот</div>
            <div style="font-size:28px;font-weight:700;">{{ number_format($revenue, 0, '.', ' ') }} KZT</div>
        </div>
        <div style="border:1px solid #ececf1;border-radius:8px;padding:12px;">
            <div style="font-size:12px;color:#666;">Просмотры страниц</div>
            <div style="font-size:28px;font-weight:700;">{{ number_format($pageViewsTotal, 0, '.', ' ') }}</div>
        </div>
    </div>

    <h4>Топ страниц</h4>
    <table>
        <thead>
        <tr>
            <th>Путь</th>
            <th>Просмотры</th>
        </tr>
        </thead>
        <tbody>
        @forelse($topPages as $row)
            <tr>
                <td>{{ $row->path }}</td>
                <td>{{ number_format((int) $row->total_views, 0, '.', ' ') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="2">Пока нет данных по просмотрам.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
