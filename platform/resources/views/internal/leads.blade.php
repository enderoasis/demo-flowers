<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mission Control - Лиды</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7fb; margin: 0; color: #1d1d1f; }
        .container { max-width: 1200px; margin: 24px auto; background: #fff; border: 1px solid #ececf1; border-radius: 12px; padding: 20px; }
        .notice { margin-bottom: 14px; background: #eefaf2; border: 1px solid #cce8d5; border-radius: 8px; padding: 10px; }
        .nav a { margin-right: 12px; color: #4e5cf8; text-decoration: none; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border-bottom: 1px solid #ececf1; padding: 10px; text-align: left; vertical-align: top; font-size: 14px; }
        input, select, textarea { width: 100%; box-sizing: border-box; border: 1px solid #d8d8df; border-radius: 8px; padding: 8px 10px; font-size: 14px; }
        textarea { min-height: 60px; }
        button { border: 0; border-radius: 8px; padding: 8px 12px; cursor: pointer; background: #4e5cf8; color: #fff; }
        .mini { font-size: 12px; color: #666; }
    </style>
</head>
<body>
<div class="container">
    <h2>Mission Control - Лиды и Demo Lifecycle</h2>
    <div class="nav">
        <a href="{{ route('internal.demo-generator') }}">Генератор демо</a>
        <a href="{{ route('internal.leads.index') }}">Лиды</a>
        <a href="{{ route('internal.domains.index') }}">Домены</a>
        <a href="{{ route('internal.payments.index') }}">Оплаты</a>
        <form method="post" action="{{ route('internal.logout') }}" style="display:inline;">
            @csrf
            <button type="submit" style="background:#111;">Выйти</button>
        </form>
    </div>

    @if(session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    <h3>Добавить лид</h3>
    <form method="post" action="{{ route('internal.leads.store') }}">
        @csrf
        <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;">
            <input name="shop_name" placeholder="Название магазина" required>
            <input name="city" placeholder="Город" required>
            <input name="phone" placeholder="Телефон">
            <input name="whatsapp" placeholder="WhatsApp">
            <input name="instagram" placeholder="Instagram">
            <input name="source" placeholder="Источник (2GIS/Instagram/Referral)">
            <textarea style="grid-column:1 / -1;" name="notes" placeholder="Комментарий"></textarea>
        </div>
        <button type="submit" style="margin-top:8px;">Добавить лид</button>
    </form>

    <h3 style="margin-top:16px;">Список лидов</h3>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Лид</th>
            <th>Статус</th>
            <th>Тенант / Демо</th>
            <th>Lifecycle действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse($leads as $lead)
            <tr>
                <td>#{{ $lead->id }}</td>
                <td>
                    <strong>{{ $lead->shop_name }}</strong><br>
                    <span class="mini">{{ $lead->city }} | {{ $lead->phone ?: '-' }} | {{ $lead->source ?: '-' }}</span><br>
                    <span class="mini">WA: {{ $lead->whatsapp ?: '-' }} | IG: {{ $lead->instagram ?: '-' }}</span><br>
                    <span class="mini">Комментарий: {{ $lead->notes ?: '-' }}</span>
                </td>
                <td>
                    <form method="post" action="{{ route('internal.leads.status', $lead) }}">
                        @csrf
                        @method('put')
                        <select name="status">
                            <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>new</option>
                            <option value="researched" {{ $lead->status === 'researched' ? 'selected' : '' }}>researched</option>
                            <option value="demo_sent" {{ $lead->status === 'demo_sent' ? 'selected' : '' }}>demo_sent</option>
                            <option value="negotiation" {{ $lead->status === 'negotiation' ? 'selected' : '' }}>negotiation</option>
                            <option value="won" {{ $lead->status === 'won' ? 'selected' : '' }}>won</option>
                            <option value="lost" {{ $lead->status === 'lost' ? 'selected' : '' }}>lost</option>
                        </select>
                        <button style="margin-top:6px;" type="submit">Сохранить</button>
                    </form>
                </td>
                <td>
                    @if($lead->tenant)
                        <div><strong>{{ $lead->tenant->name }}</strong> ({{ $lead->tenant->slug }})</div>
                        <div class="mini">Демо URL: {{ $lead->tenant->demo_url }}</div>
                        <div class="mini">Demo expires: {{ $lead->tenant->demo_expires_at ?: 'не задано' }}</div>
                    @else
                        <div class="mini">Тенант не привязан</div>
                    @endif
                </td>
                <td>
                    <form method="post" action="{{ route('internal.leads.link-tenant', $lead) }}" style="margin-bottom:8px;">
                        @csrf
                        <select name="tenant_id">
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant->id }}" {{ $lead->tenant_id === $tenant->id ? 'selected' : '' }}>
                                    #{{ $tenant->id }} {{ $tenant->name }} ({{ $tenant->slug }})
                                </option>
                            @endforeach
                        </select>
                        <button style="margin-top:6px;" type="submit">Привязать тенант</button>
                    </form>

                    <form method="post" action="{{ route('internal.leads.demo-sent', $lead) }}" style="margin-bottom:6px;">
                        @csrf
                        <button type="submit">Отметить demo sent</button>
                    </form>

                    <form method="post" action="{{ route('internal.leads.extend-demo', $lead) }}">
                        @csrf
                        <button type="submit">Продлить демо +7 дней</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Лидов пока нет.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
