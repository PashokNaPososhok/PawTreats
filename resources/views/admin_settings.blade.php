@extends('layouts.site')
@section('title','Настройки — Админка PawTreats')
@section('content')
<section class="container page-hero"><div class="eyebrow">Админка</div><h1>Настройки сайта</h1><p>Контакты, телефон кнопки “Позвонить” и базовые SEO-данные.</p></section>
<section class="container admin-layout">
@include('layouts.admin-sidebar')
<form class="admin-card" method="POST" action="{{ route('admin.settings.update') }}">@csrf
<div class="form-grid">
    <div><label>Название сайта</label><input name="site_name" value="{{ $settings['site_name'] ?? 'PawTreats' }}"></div>
    <div><label>Телефон менеджера</label><input name="manager_phone" value="{{ $settings['manager_phone'] ?? '8 (800) 555-45-67' }}"></div>
    <div><label>Email</label><input name="email" value="{{ $settings['email'] ?? 'info@pawtreats.ru' }}"></div>
    <div><label>График</label><input name="work_time" value="{{ $settings['work_time'] ?? 'ежедневно с 9:00 до 21:00' }}"></div>
    <div class="full"><label>Адрес</label><input name="address" value="{{ $settings['address'] ?? 'г. Москва, ул. Лапкина, 15' }}"></div>
    <div class="full"><label>Meta Title</label><input name="meta_title" value="{{ $settings['meta_title'] ?? 'PawTreats — лакомства для питомцев' }}"></div>
    <div class="full"><label>Meta Description</label><textarea name="meta_description">{{ $settings['meta_description'] ?? 'Интернет-магазин натуральных лакомств для собак и кошек PawTreats.' }}</textarea></div>
</div><button class="btn mt-3">Сохранить настройки</button></form>
</section>
@endsection
