<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Витрина тенанта</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f8fb; margin: 0; }
        .container { max-width: 900px; margin: 32px auto; background: #fff; border: 1px solid #ececf1; border-radius: 12px; padding: 24px; }
        h1 { margin-top: 0; }
        .meta { font-size: 14px; color: #444; line-height: 1.6; }
        .note { margin-top: 16px; background: #eef6ff; border: 1px solid #cfe4ff; border-radius: 8px; padding: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h1>{{ $tenant->name ?? 'Тенант' }}</h1>
    <div class="meta">
        <div><strong>ID:</strong> {{ $tenant->id }}</div>
        <div><strong>Slug:</strong> {{ $tenant->slug ?? '-' }}</div>
        <div><strong>Город:</strong> {{ $tenant->city ?? '-' }}</div>
        <div><strong>Телефон:</strong> {{ $tenant->phone ?? '-' }}</div>
        <div><strong>Статус:</strong> {{ $tenant->status ?? '-' }}</div>
    </div>
    <div class="note">
        Тенант-маршрутизация по домену работает. Следующий шаг: подключаем динамическую витрину из шаблона.
    </div>
</div>
</body>
</html>
