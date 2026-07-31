<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Генератор демо</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7fb; color: #1d1d1f; margin: 0; }
        .container { max-width: 920px; margin: 32px auto; background: #fff; border: 1px solid #ececf1; border-radius: 12px; padding: 24px; }
        h1 { margin-top: 0; font-size: 24px; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .full { grid-column: 1 / -1; }
        label { display: block; font-size: 13px; margin-bottom: 6px; color: #4a4a50; }
        input, textarea { width: 100%; box-sizing: border-box; border: 1px solid #d8d8df; border-radius: 8px; padding: 10px 12px; font-size: 14px; }
        textarea { min-height: 90px; resize: vertical; }
        .actions { margin-top: 16px; display: flex; gap: 10px; align-items: center; }
        button { background: #e91e63; color: #fff; border: 0; border-radius: 8px; padding: 10px 14px; cursor: pointer; font-weight: 600; }
        .link { color: #e91e63; text-decoration: none; }
        .notice { margin-bottom: 16px; background: #f2fff5; border: 1px solid #cdebd5; border-radius: 8px; padding: 10px; font-size: 14px; }
        pre { background: #fafafe; border: 1px solid #e8e8f0; border-radius: 8px; padding: 12px; overflow: auto; font-size: 12px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Генератор демо для цветочного магазина</h1>
    <p>Заполните данные, чтобы создать JSON-метаданные для автопровижининга.</p>

    @if (session('status'))
        <div class="notice">
            <div>{{ session('status') }}</div>
            <div><strong>Ссылка на демо:</strong> {{ session('demo_url') }}</div>
            <div><strong>Файл метаданных:</strong> {{ session('metadata_path') }}</div>
            @if(session('provisioning_run_id'))
                <div><strong>Provisioning Run ID:</strong> {{ session('provisioning_run_id') }}</div>
            @endif
            @if(session('provisioning_steps'))
                <div><strong>Шаги:</strong> {{ json_encode(session('provisioning_steps'), JSON_UNESCAPED_UNICODE) }}</div>
            @endif
        </div>
    @endif

    <form method="post" action="{{ route('internal.demo-generator.store') }}">
        @csrf
        <div class="grid">
            <div><label>Название магазина*</label><input name="shop_name" value="{{ old('shop_name') }}" required></div>
            <div><label>Город*</label><input name="city" value="{{ old('city') }}" required></div>
            <div><label>Телефон*</label><input name="phone" value="{{ old('phone') }}" required></div>
            <div><label>WhatsApp</label><input name="whatsapp" value="{{ old('whatsapp') }}"></div>
            <div><label>Email</label><input name="email" type="email" value="{{ old('email') }}"></div>
            <div><label>Адрес</label><input name="address" value="{{ old('address') }}"></div>
            <div><label>Instagram</label><input name="instagram" value="{{ old('instagram') }}"></div>
            <div><label>Facebook</label><input name="facebook" value="{{ old('facebook') }}"></div>
            <div><label>Основной цвет*</label><input name="primary_color" value="{{ old('primary_color', '#e91e63') }}" required></div>
            <div><label>Дополнительный цвет*</label><input name="secondary_color" value="{{ old('secondary_color', '#6d4c41') }}" required></div>
            <div><label>Часы работы</label><input name="working_hours" value="{{ old('working_hours') }}"></div>
            <div><label>Ссылка на логотип (URL)</label><input name="logo_url" value="{{ old('logo_url') }}"></div>
            <div class="full"><label>Информация о доставке</label><input name="delivery_info" value="{{ old('delivery_info') }}"></div>
            <div class="full"><label>Короткое описание</label><textarea name="short_description">{{ old('short_description') }}</textarea></div>
            <div><label>Заголовок Hero</label><input name="hero_title" value="{{ old('hero_title') }}"></div>
            <div><label>Подзаголовок Hero</label><input name="hero_subtitle" value="{{ old('hero_subtitle') }}"></div>
            <div class="full"><label>Избранные товары (через запятую)</label><input name="featured_products" value="{{ old('featured_products') }}"></div>
            <div class="full"><label>Начальные категории (через запятую)</label><input name="initial_categories" value="{{ old('initial_categories') }}"></div>
        </div>
        <div class="actions">
            <button type="submit">Сгенерировать метаданные</button>
            <a href="{{ route('template.preview') }}" class="link">Открыть шаблон</a>
            <a href="{{ route('internal.leads.index') }}" class="link">Лиды</a>
            <a href="{{ route('internal.domains.index') }}" class="link">Домены</a>
            <a href="{{ route('internal.payments.index') }}" class="link">Оплаты</a>
            <form method="post" action="{{ route('internal.logout') }}" style="display:inline;">
                @csrf
                <button type="submit" style="background:#111;margin-left:8px;">Выйти</button>
            </form>
        </div>
    </form>

    @if (session('metadata'))
        <h3>Сгенерированные метаданные (предпросмотр)</h3>
        <pre>{{ json_encode(session('metadata'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
    @endif
</div>
</body>
</html>
