@extends('tenant.admin.layout')

@section('content')
    <h3>Заказы</h3>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Товар</th>
            <th>Клиент</th>
            <th>Кол-во</th>
            <th>Сумма</th>
            <th>Доставка/Оплата</th>
            <th>Комментарий</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->product?->name ?: 'Удален' }}</td>
                <td>
                    {{ $order->customer_name }}<br>
                    <span style="font-size:12px;color:#666;">{{ $order->customer_phone }}</span>
                </td>
                <td>{{ $order->quantity }}</td>
                <td>
                    {{ number_format((float) $order->final_total, 0, '.', ' ') }} KZT
                    @if((float) $order->discount_amount > 0)
                        <div style="font-size:12px;color:#666;">Скидка: -{{ number_format((float) $order->discount_amount, 0, '.', ' ') }} KZT</div>
                    @endif
                    @if($order->coupon_code)
                        <div style="font-size:12px;color:#666;">Купон: {{ $order->coupon_code }}</div>
                    @endif
                </td>
                <td>
                    <div>{{ $order->delivery_method ?: '-' }}</div>
                    <div style="font-size:12px;color:#666;">{{ $order->payment_method ?: '-' }}</div>
                    @if($order->delivery_address)
                        <div style="font-size:12px;color:#666;">{{ $order->delivery_address }}</div>
                    @endif
                </td>
                <td>{{ $order->notes ?: '-' }}</td>
                <td>{{ $order->status }}</td>
                <td>
                    <form method="post" action="{{ route('tenant.admin.orders.status', $order) }}">
                        @csrf
                        @method('put')
                        <select name="status">
                            <option value="new" {{ $order->status === 'new' ? 'selected' : '' }}>new</option>
                            <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>confirmed</option>
                            <option value="in_progress" {{ $order->status === 'in_progress' ? 'selected' : '' }}>in_progress</option>
                            <option value="done" {{ $order->status === 'done' ? 'selected' : '' }}>done</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>cancelled</option>
                        </select>
                        <button type="submit" style="margin-top:6px;">Обновить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9">Заказов пока нет.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
