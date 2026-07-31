@extends('tenant.admin.layout')

@section('content')
    <h3>Купоны</h3>

    <form method="post" action="{{ route('tenant.admin.coupons.store') }}" style="margin-bottom:16px;">
        @csrf
        <div class="grid2">
            <div>
                <label>Код</label>
                <input name="code" placeholder="FLOWERS10" required>
            </div>
            <div>
                <label>Тип скидки</label>
                <select name="discount_type">
                    <option value="percent">percent</option>
                    <option value="fixed">fixed</option>
                </select>
            </div>
            <div>
                <label>Значение скидки</label>
                <input type="number" step="0.01" min="0.01" name="discount_value" required>
            </div>
            <div>
                <label>Лимит использований</label>
                <input type="number" min="1" name="usage_limit" placeholder="пусто = без лимита">
            </div>
            <div>
                <label>Действует до</label>
                <input type="datetime-local" name="expires_at">
            </div>
        </div>
        <button type="submit" style="margin-top:8px;">Добавить купон</button>
    </form>

    <table>
        <thead>
        <tr>
            <th>Код</th>
            <th>Скидка</th>
            <th>Использование</th>
            <th>Срок</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse($coupons as $coupon)
            <tr>
                <td><strong>{{ $coupon->code }}</strong></td>
                <td>{{ $coupon->discount_type }}: {{ $coupon->discount_value }}</td>
                <td>{{ $coupon->used_count }} / {{ $coupon->usage_limit ?: 'unlimited' }}</td>
                <td>{{ $coupon->expires_at ?: '-' }}</td>
                <td>{{ $coupon->is_active ? 'active' : 'disabled' }}</td>
                <td>
                    <form method="post" action="{{ route('tenant.admin.coupons.update', $coupon) }}" style="margin-bottom:6px;">
                        @csrf
                        @method('put')
                        <div class="grid2">
                            <select name="discount_type">
                                <option value="percent" {{ $coupon->discount_type === 'percent' ? 'selected' : '' }}>percent</option>
                                <option value="fixed" {{ $coupon->discount_type === 'fixed' ? 'selected' : '' }}>fixed</option>
                            </select>
                            <input type="number" step="0.01" min="0.01" name="discount_value" value="{{ $coupon->discount_value }}">
                            <input type="number" min="1" name="usage_limit" value="{{ $coupon->usage_limit }}">
                            <input type="datetime-local" name="expires_at" value="{{ $coupon->expires_at ? $coupon->expires_at->format('Y-m-d\TH:i') : '' }}">
                            <select name="is_active" style="grid-column:1 / -1;">
                                <option value="1" {{ $coupon->is_active ? 'selected' : '' }}>active</option>
                                <option value="0" {{ ! $coupon->is_active ? 'selected' : '' }}>disabled</option>
                            </select>
                        </div>
                        <button type="submit" style="margin-top:6px;">Сохранить</button>
                    </form>
                    <form method="post" action="{{ route('tenant.admin.coupons.destroy', $coupon) }}">
                        @csrf
                        @method('delete')
                        <button class="btn-danger" type="submit">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Купонов пока нет.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
