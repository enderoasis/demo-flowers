<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Подключение доменов</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7fb; color: #1d1d1f; margin: 0; }
        .container { max-width: 1100px; margin: 32px auto; background: #fff; border: 1px solid #ececf1; border-radius: 12px; padding: 24px; }
        .notice { margin-bottom: 16px; background: #f2fff5; border: 1px solid #cdebd5; border-radius: 8px; padding: 10px; font-size: 14px; }
        .warning { margin-bottom: 16px; background: #fff9ed; border: 1px solid #ffdfad; border-radius: 8px; padding: 10px; font-size: 14px; }
        h1 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border-bottom: 1px solid #ececf1; padding: 10px; text-align: left; font-size: 14px; vertical-align: top; }
        input { width: 100%; box-sizing: border-box; border: 1px solid #d8d8df; border-radius: 8px; padding: 8px 10px; font-size: 14px; }
        button { background: #4e5cf8; color: #fff; border: 0; border-radius: 8px; padding: 8px 12px; cursor: pointer; font-size: 13px; }
        .small { font-size: 12px; color: #555; }
        .tag { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 12px; }
        .tag.pending { background: #fff1f1; color: #8f1b1b; }
        .tag.verified { background: #edfff2; color: #1f7a3d; }
        .links { margin-top: 8px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Подключение пользовательских доменов</h1>
    <p>Поток: покупка домена (при необходимости), настройка A-записи, проверка DNS и контроль передачи клиенту.</p>
    <div class="small">Ожидаемый IP сервера из <code>APP_SERVER_IP</code>: <strong>{{ $expectedIp ?: 'не задан' }}</strong></div>

    <div class="links">
        <a href="{{ route('internal.demo-generator') }}">Назад к генератору демо</a>
        <a href="{{ route('internal.leads.index') }}" style="margin-left:10px;">Лиды</a>
        <a href="{{ route('internal.payments.index') }}" style="margin-left:10px;">Оплаты</a>
        <form method="post" action="{{ route('internal.logout') }}" style="display:inline;margin-left:10px;">
            @csrf
            <button type="submit" style="background:#111;">Выйти</button>
        </form>
    </div>

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    @if (! $pskzConfigured)
        <div class="warning">
            Ключи PS.kz API не настроены. Ручной DNS-поток продолжает работать.
        </div>
    @endif

    <table>
        <thead>
        <tr>
            <th>Тенант</th>
            <th>Добавить домен</th>
            <th>Домены</th>
        </tr>
        </thead>
        <tbody>
        @forelse($tenants as $tenant)
            <tr>
                <td>
                    <strong>{{ $tenant->name }}</strong><br>
                    <span class="small">{{ $tenant->city }} | {{ $tenant->phone }}</span><br>
                    <span class="small">Демо: {{ $tenant->demo_url }}</span>
                </td>
                <td>
                    <form method="post" action="{{ route('internal.domains.store', $tenant) }}">
                        @csrf
                        <input name="domain" placeholder="example.kz" />
                        <div style="margin-top:8px;">
                            <select name="ownership_model" style="width:100%; border: 1px solid #d8d8df; border-radius:8px; padding:8px 10px;">
                                <option value="client_owned">Домен клиента</option>
                                <option value="platform_managed">Платформа покупает в PS.kz и передает</option>
                            </select>
                        </div>
                        <div style="margin-top:8px;">
                            <input name="registrar_order_ref" placeholder="Номер заказа PS.kz (необязательно)">
                        </div>
                        <div style="margin-top:8px;">
                            <input name="transfer_notes" placeholder="Комментарий по передаче (необязательно)">
                        </div>
                        <div style="margin-top:8px;">
                            <button type="submit">Добавить домен</button>
                        </div>
                    </form>
                    <div class="small" style="margin-top:8px;">
                        DNS для клиента: A-запись <code>@</code> -> <code>{{ $expectedIp ?: 'APP_SERVER_IP' }}</code>
                    </div>
                </td>
                <td>
                    @forelse($tenant->domains as $domain)
                        <div style="margin-bottom:10px;">
                            <strong>{{ $domain->domain }}</strong>
                            <span class="tag {{ $domain->status }}">{{ $domain->status }}</span>
                            <div class="small">
                                Тип: {{ $domain->type }} |
                                Владение: {{ $domain->ownership_model }} |
                                Регистратор: {{ $domain->registrar ?: 'нет' }} |
                                Передача: {{ $domain->transfer_status }} |
                                Резолвится в: {{ $domain->resolved_ip ?: 'не проверено' }} |
                                Последняя проверка: {{ $domain->last_checked_at ?: 'никогда' }}
                            </div>
                            @if($domain->type === 'custom')
                                <form method="post" action="{{ route('internal.domains.verify', [$tenant, $domain]) }}" style="margin-top:6px;">
                                    @csrf
                                    <button type="submit">Проверить DNS</button>
                                </form>
                                <form method="post" action="{{ route('internal.domains.transfer', [$tenant, $domain]) }}" style="margin-top:6px;">
                                    @csrf
                                    <select name="transfer_status" style="width:100%; border: 1px solid #d8d8df; border-radius:8px; padding:8px 10px;">
                                        <option value="na" {{ $domain->transfer_status === 'na' ? 'selected' : '' }}>Не требуется</option>
                                        <option value="pending" {{ $domain->transfer_status === 'pending' ? 'selected' : '' }}>Ожидает</option>
                                        <option value="in_progress" {{ $domain->transfer_status === 'in_progress' ? 'selected' : '' }}>В процессе</option>
                                        <option value="completed" {{ $domain->transfer_status === 'completed' ? 'selected' : '' }}>Завершено</option>
                                    </select>
                                    <div style="margin-top:6px;">
                                        <input name="registrar_order_ref" value="{{ $domain->registrar_order_ref }}" placeholder="Номер заказа PS.kz">
                                    </div>
                                    <div style="margin-top:6px;">
                                        <input name="transfer_notes" value="{{ $domain->transfer_notes }}" placeholder="Комментарий по передаче">
                                    </div>
                                    <div style="margin-top:6px;">
                                        <button type="submit">Обновить статус передачи</button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @empty
                        <span class="small">Домены пока не добавлены.</span>
                    @endforelse
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3">Пока нет тенантов. Сначала создайте демо в генераторе.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
