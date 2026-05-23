@extends('layouts.site')
@section('title', 'Контакты — PawTreats')
@section('description', 'Адрес, телефон, email и карта магазина PawTreats.')
@section('content')
@php
    $settings = \App\Models\SiteSetting::pluck('value', 'key')->toArray();
@endphp
<section class="container page-hero page-hero-photo">
    <div>
        <div class="eyebrow">Контакты</div>
        <h1>Свяжитесь с нами</h1>
        <p>Напишите, позвоните или приезжайте в магазин. Кнопка звонка всегда рядом, чтобы менеджер не прятался в кустах.</p>
    </div>
    <img src="{{ asset('assets/img/pets/dog_look.webp') }}" alt="Собака PawTreats">
</section>
<section class="container two-col">
    <div class="detail-card">
        <h2>Данные магазина</h2>
        <p><b>Адрес:</b> {{ $settings['address'] ?? 'г. Москва, ул. Лапкина, 15' }}</p>
        <p><b>Телефон:</b> {{ $settings['manager_phone'] ?? '8 (800) 555-45-67' }}</p>
        <p><b>Email:</b> {{ $settings['email'] ?? 'info@pawtreats.ru' }}</p>
        <p><b>График:</b> {{ $settings['work_time'] ?? 'ежедневно с 9:00 до 21:00' }}</p>
        <a class="btn" href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['manager_phone'] ?? '88005554567') }}">Позвонить менеджеру</a>
    </div>
    <div class="map-placeholder">
        <div>
            <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A47e3c5b746e5c23bf83e8712f0a1e5511b91129cab2b0efbc5d4f4c2f5514947&amp;width=546&amp;height=350&amp;lang=ru_RU&amp;scroll=true"></script>
        </div>
    </div>
</section>
@endsection
