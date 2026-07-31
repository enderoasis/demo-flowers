<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в админку - {{ $tenant->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f7f7fb; margin:0; color:#1d1d1f; }
        .card { max-width:420px; margin:72px auto; background:#fff; border:1px solid #ececf1; border-radius:12px; padding:20px; }
        input { width:100%; box-sizing:border-box; border:1px solid #d8d8df; border-radius:8px; padding:10px; margin-bottom:10px; }
        button { border:0; border-radius:8px; padding:10px 12px; background:#4e5cf8; color:#fff; cursor:pointer; width:100%; }
        .notice { margin-bottom:10px; background:#fff2f2; border:1px solid #eecaca; border-radius:8px; padding:8px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Вход в админку</h2>
    <div style="margin-bottom:10px;color:#666;">{{ $tenant->name }} ({{ $tenant->city }})</div>
    @if(session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif
    <form method="post" action="{{ route('tenant.login.submit') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Пароль</label>
        <input type="password" name="password" required>
        <button type="submit">Войти</button>
    </form>
</div>
</body>
</html>
