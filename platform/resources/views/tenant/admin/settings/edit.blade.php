@extends('tenant.admin.layout')

@section('content')
    <h3>Настройки магазина</h3>

    <form method="post" action="{{ route('tenant.admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="grid2">
            <div>
                <label>Название магазина</label>
                <input name="shop_name" value="{{ $tenant->name }}" required>
            </div>
            <div>
                <label>Город</label>
                <input name="city" value="{{ $tenant->city }}" required>
            </div>
            <div>
                <label>Телефон</label>
                <input name="phone" value="{{ $tenant->phone }}" required>
            </div>
            <div>
                <label>Hero заголовок</label>
                <input name="hero_title" value="{{ data_get($tenant, 'data.hero.title') }}">
            </div>
            <div>
                <label>Hero подзаголовок</label>
                <input name="hero_subtitle" value="{{ data_get($tenant, 'data.hero.subtitle') }}">
            </div>
            <div>
                <label>URL логотипа</label>
                <input name="logo_url" value="{{ data_get($tenant, 'data.branding.logo_url') }}">
            </div>
            <div>
                <label>Файл логотипа (Cloudinary)</label>
                <input name="logo_file" type="file" accept="image/*">
            </div>
            <div>
                <label>Текущий логотип</label>
                @if(data_get($tenant, 'data.branding.logo_url'))
                    <a href="{{ data_get($tenant, 'data.branding.logo_url') }}" target="_blank">Открыть</a>
                @else
                    <span>-</span>
                @endif
            </div>
        </div>
        <button type="submit" style="margin-top:12px;">Сохранить настройки</button>
    </form>
@endsection
