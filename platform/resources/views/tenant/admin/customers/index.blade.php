@extends('tenant.admin.layout')

@section('content')
    <h3>Клиенты</h3>
    <table>
        <thead>
        <tr>
            <th>Клиент</th>
            <th>Телефон</th>
            <th>Заказов</th>
            <th>Потрачено</th>
            <th>Последний заказ</th>
        </tr>
        </thead>
        <tbody>
        @forelse($customers as $customer)
            <tr>
                <td>{{ $customer->customer_name }}</td>
                <td>{{ $customer->customer_phone }}</td>
                <td>{{ $customer->orders_count }}</td>
                <td>{{ number_format((float) $customer->total_spent, 0, '.', ' ') }} KZT</td>
                <td>{{ $customer->last_order_at ?: '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Клиентов пока нет.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
