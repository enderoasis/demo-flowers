<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Админка тенанта' }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7fb; margin: 0; color: #1d1d1f; }
        .wrap { max-width: 1100px; margin: 24px auto; background: #fff; border: 1px solid #ececf1; border-radius: 12px; padding: 20px; }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px; }
        .menu a { margin-right: 12px; color: #4e5cf8; text-decoration: none; font-weight: 600; }
        .notice { margin-bottom: 14px; background: #eefaf2; border: 1px solid #cce8d5; border-radius: 8px; padding: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #ececf1; padding: 10px; text-align: left; vertical-align: top; font-size: 14px; }
        input, textarea, select { width: 100%; box-sizing: border-box; border: 1px solid #d8d8df; border-radius: 8px; padding: 8px 10px; font-size: 14px; }
        textarea { min-height: 80px; }
        button { border: 0; border-radius: 8px; padding: 8px 12px; cursor: pointer; background: #4e5cf8; color: #fff; }
        .btn-danger { background: #c62828; }
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <div>
            <h2 style="margin:0;">{{ $tenant->name }} — админка</h2>
            <div style="font-size:13px;color:#666;">{{ $tenant->city }} | {{ $tenant->phone }}</div>
        </div>
        <div class="menu">
            <a href="{{ route('tenant.admin.analytics.index') }}">Аналитика</a>
            <a href="{{ route('tenant.admin.customers.index') }}">Клиенты</a>
            <a href="{{ route('tenant.admin.orders.index') }}">Заказы</a>
            <a href="{{ route('tenant.admin.categories.index') }}">Категории</a>
            <a href="{{ route('tenant.admin.products.index') }}">Товары</a>
            <a href="{{ route('tenant.admin.coupons.index') }}">Купоны</a>
            <a href="{{ route('tenant.admin.settings.edit') }}">Настройки</a>
            <a href="{{ route('tenant.admin.content.edit') }}">Контент/SEO</a>
            <a href="{{ route('tenant.home') }}">Витрина</a>
            <form method="post" action="{{ route('tenant.logout') }}" style="display:inline;">
                @csrf
                <button type="submit" style="background:#111;">Выйти</button>
            </form>
        </div>
    </div>

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
