<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mission Control - Оплаты</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7fb; margin: 0; color: #1d1d1f; }
        .container { max-width: 1200px; margin: 24px auto; background: #fff; border: 1px solid #ececf1; border-radius: 12px; padding: 20px; }
        .notice { margin-bottom: 14px; background: #eefaf2; border: 1px solid #cce8d5; border-radius: 8px; padding: 10px; }
        .nav a { margin-right: 12px; color: #4e5cf8; text-decoration: none; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border-bottom: 1px solid #ececf1; padding: 10px; text-align: left; vertical-align: top; font-size: 14px; }
        input, select { width: 100%; box-sizing: border-box; border: 1px solid #d8d8df; border-radius: 8px; padding: 8px 10px; font-size: 14px; }
        button { border: 0; border-radius: 8px; padding: 8px 12px; cursor: pointer; background: #4e5cf8; color: #fff; }
        .btn-danger { background: #c62828; }
        .tag { display:inline-block; border-radius:999px; padding:2px 8px; font-size:12px; }
        .issued { background:#eef4ff; color:#1f4bb6; }
        .paid { background:#edfff2; color:#1f7a3d; }
        .overdue { background:#fff1f1; color:#8f1b1b; }
    </style>
</head>
<body>
<div class="container">
    <h2>Mission Control - Оплаты (Kaspi)</h2>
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

    <form method="post" action="{{ route('internal.payments.run-cycle') }}" style="margin-bottom:14px;">
        @csrf
        <button type="submit">Запустить billing cycle (reminders/overdue/suspend)</button>
        <span style="font-size:12px;color:#666;margin-left:8px;">Авто suspend через {{ $graceDays }} дн. после due date</span>
    </form>

    <h3>Выставить счет</h3>
    <table>
        <thead>
        <tr>
            <th>Тенант</th>
            <th>Данные счета</th>
            <th>Последний счет</th>
        </tr>
        </thead>
        <tbody>
        @forelse($tenants as $tenant)
            @php($lastInvoice = $tenant->invoices->first())
            <tr>
                <td>
                    <strong>{{ $tenant->name }}</strong><br>
                    <span style="font-size:12px;color:#666;">{{ $tenant->city }} | {{ $tenant->phone }} | статус: {{ $tenant->status }}</span>
                </td>
                <td>
                    <form method="post" action="{{ route('internal.payments.issue', $tenant) }}">
                        @csrf
                        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;">
                            <input type="number" name="amount_kzt" value="{{ $defaultAmount }}" min="1" step="1" placeholder="Сумма KZT" required>
                            <input type="date" name="due_date" value="{{ now()->addDays(5)->format('Y-m-d') }}" required>
                            <input type="date" name="period_from" value="{{ now()->startOfMonth()->format('Y-m-d') }}" required>
                            <input type="date" name="period_to" value="{{ now()->endOfMonth()->format('Y-m-d') }}" required>
                            <input style="grid-column:1 / -1;" name="payment_comment" placeholder="Комментарий (например: Оплата через Kaspi перевод)">
                        </div>
                        <button style="margin-top:8px;" type="submit">Выставить счет</button>
                    </form>
                </td>
                <td>
                    @if($lastInvoice)
                        <div>#{{ $lastInvoice->id }} | {{ number_format((float) $lastInvoice->amount_kzt, 0, '.', ' ') }} KZT</div>
                        <div>Период: {{ $lastInvoice->period_from?->format('d.m.Y') }} - {{ $lastInvoice->period_to?->format('d.m.Y') }}</div>
                        <div>Срок: {{ $lastInvoice->due_date?->format('d.m.Y') }}</div>
                        <span class="tag {{ $lastInvoice->status }}">{{ $lastInvoice->status }}</span>
                    @else
                        Нет счетов
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="3">Тенантов пока нет.</td></tr>
        @endforelse
        </tbody>
    </table>

    <h3 style="margin-top:18px;">Последние счета</h3>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Тенант</th>
            <th>Сумма</th>
            <th>Период</th>
            <th>Kaspi Ref</th>
            <th>Статус</th>
            <th>Due / Reminder</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse($invoices as $invoice)
            <tr>
                <td>#{{ $invoice->id }}</td>
                <td>{{ $invoice->tenant?->name }}</td>
                <td>{{ number_format((float) $invoice->amount_kzt, 0, '.', ' ') }} KZT</td>
                <td>{{ $invoice->period_from?->format('d.m.Y') }} - {{ $invoice->period_to?->format('d.m.Y') }}</td>
                <td>{{ $invoice->kaspi_reference ?: '-' }}</td>
                <td><span class="tag {{ $invoice->status }}">{{ $invoice->status }}</span></td>
                <td>
                    <div>Due: {{ $invoice->due_date?->format('d.m.Y') }}</div>
                    <div style="font-size:12px;color:#666;">Reminders: {{ $invoice->reminders_count ?? 0 }}</div>
                    <div style="font-size:12px;color:#666;">Last: {{ $invoice->last_reminder_at ?: '-' }}</div>
                </td>
                <td>
                    <form method="post" action="{{ route('internal.payments.paid', $invoice) }}" style="margin-bottom:6px;">
                        @csrf
                        <input name="kaspi_reference" placeholder="Kaspi reference">
                        <input name="payment_comment" placeholder="Комментарий оплаты" style="margin-top:6px;">
                        <button style="margin-top:6px;" type="submit">Подтвердить оплату</button>
                    </form>
                    <form method="post" action="{{ route('internal.payments.overdue', $invoice) }}">
                        @csrf
                        <button class="btn-danger" type="submit">Отметить просрочено</button>
                    </form>
                    <form method="post" action="{{ route('internal.payments.reminder', $invoice) }}" style="margin-top:6px;">
                        @csrf
                        <button type="submit">Отметить напоминание</button>
                    </form>
                    <form method="post" action="{{ route('internal.payments.suspend', $invoice) }}" style="margin-top:6px;">
                        @csrf
                        <button class="btn-danger" type="submit">Suspend tenant</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8">Счетов пока нет.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
