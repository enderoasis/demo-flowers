@extends('tenant.admin.layout')

@php
    $loadField = function (string $page, string $locale, string $field) use ($tenant) {
        $localized = data_get($tenant, "data.content.{$page}.{$locale}.{$field}");
        if (filled($localized)) {
            return $localized;
        }
        if ($locale === 'ru') {
            return data_get($tenant, "data.content.{$page}.{$field}");
        }
        return null;
    };
@endphp

@section('content')
    <h3>Контентные страницы и SEO</h3>
    <p style="font-size:13px;color:#666;">Пустые поля — демо-текст из шаблона витрины.</p>
    <form method="post" action="{{ route('tenant.admin.content.update') }}">
        @csrf
        @method('put')

        <h4>Контакты</h4>
        <div class="grid2">
            <div><label>Заголовок (рус)</label><input name="contact_title_ru" value="{{ $loadField('contact', 'ru', 'title') }}"></div>
            <div><label>Заголовок (қаз)</label><input name="contact_title_kk" value="{{ $loadField('contact', 'kk', 'title') }}"></div>
        </div>
        <div style="margin-top:8px;"><label>Текст (рус)</label><textarea name="contact_body_ru">{{ $loadField('contact', 'ru', 'body') }}</textarea></div>
        <div style="margin-top:8px;"><label>Текст (қаз)</label><textarea name="contact_body_kk">{{ $loadField('contact', 'kk', 'body') }}</textarea></div>
        <div class="grid2" style="margin-top:8px;">
            <div><label>SEO title</label><input name="seo_contact_title" value="{{ data_get($tenant, 'data.seo.contact.title') }}"></div>
            <div><label>SEO description</label><input name="seo_contact_description" value="{{ data_get($tenant, 'data.seo.contact.description') }}"></div>
        </div>

        <h4 style="margin-top:14px;">Доставка</h4>
        <div class="grid2">
            <div><label>Заголовок (рус)</label><input name="delivery_title_ru" value="{{ $loadField('delivery', 'ru', 'title') }}"></div>
            <div><label>Заголовок (қаз)</label><input name="delivery_title_kk" value="{{ $loadField('delivery', 'kk', 'title') }}"></div>
        </div>
        <div style="margin-top:8px;"><label>Текст (рус)</label><textarea name="delivery_body_ru">{{ $loadField('delivery', 'ru', 'body') }}</textarea></div>
        <div style="margin-top:8px;"><label>Текст (қаз)</label><textarea name="delivery_body_kk">{{ $loadField('delivery', 'kk', 'body') }}</textarea></div>
        <div class="grid2" style="margin-top:8px;">
            <div><label>SEO title</label><input name="seo_delivery_title" value="{{ data_get($tenant, 'data.seo.delivery.title') }}"></div>
            <div><label>SEO description</label><input name="seo_delivery_description" value="{{ data_get($tenant, 'data.seo.delivery.description') }}"></div>
        </div>

        <h4 style="margin-top:14px;">Оплата</h4>
        <div class="grid2">
            <div><label>Заголовок (рус)</label><input name="payment_title_ru" value="{{ $loadField('payment', 'ru', 'title') }}"></div>
            <div><label>Заголовок (қаз)</label><input name="payment_title_kk" value="{{ $loadField('payment', 'kk', 'title') }}"></div>
        </div>
        <div style="margin-top:8px;"><label>Текст (рус)</label><textarea name="payment_body_ru">{{ $loadField('payment', 'ru', 'body') }}</textarea></div>
        <div style="margin-top:8px;"><label>Текст (қаз)</label><textarea name="payment_body_kk">{{ $loadField('payment', 'kk', 'body') }}</textarea></div>
        <div class="grid2" style="margin-top:8px;">
            <div><label>SEO title</label><input name="seo_payment_title" value="{{ data_get($tenant, 'data.seo.payment.title') }}"></div>
            <div><label>SEO description</label><input name="seo_payment_description" value="{{ data_get($tenant, 'data.seo.payment.description') }}"></div>
        </div>

        <h4 style="margin-top:14px;">SEO главной</h4>
        <div class="grid2">
            <div><label>SEO title (главная)</label><input name="seo_home_title" value="{{ data_get($tenant, 'data.seo.home.title') }}"></div>
            <div><label>SEO description (главная)</label><input name="seo_home_description" value="{{ data_get($tenant, 'data.seo.home.description') }}"></div>
        </div>

        <button style="margin-top:12px;" type="submit">Сохранить контент и SEO</button>
    </form>
@endsection
