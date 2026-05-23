@extends('layouts.site')
@section('title', 'Личный кабинет — PawTreats')
@section('description', 'Личный кабинет покупателя PawTreats: данные пользователя и адрес доставки.')
@section('content')
<section class="container page-hero">
    <div class="eyebrow">Личный кабинет</div>
    <h1>Привет, {{ auth()->user()->name }}</h1>
    <p>Здесь можно обновить данные, адрес доставки и посмотреть историю заказов.</p>
</section>
<section class="container two-col">
    <form class="detail-card" method="POST" action="{{ route('profile.update') }}">
        @csrf
        <h2>Личные данные</h2>
        <div class="form-grid">
            <div><label>Имя</label><input name="name" value="{{ old('name', auth()->user()->name) }}" required></div>
            <div><label>Телефон</label><input name="phone" value="{{ old('phone', auth()->user()->phone) }}"></div>
            <div><label>Город</label><input name="city" value="{{ old('city', auth()->user()->city) }}"></div>
            <div><label>Email</label><input value="{{ auth()->user()->email }}" disabled></div>
            <div class="full"><label>Адрес доставки</label><input name="address" value="{{ old('address', auth()->user()->address) }}"></div>
            <div><label>Новый пароль</label><input type="password" name="password"></div>
            <div><label>Повтор пароля</label><input type="password" name="password_confirmation"></div>
        </div>
        <button class="btn mt-3" type="submit">Сохранить</button>
    </form>
    <div class="detail-card">
        <h2>Быстрые действия</h2>
        <p class="muted">Проверьте историю заказов, вернитесь в каталог или откройте корзину.</p>
        <a class="btn" href="{{ route('profile.orders') }}">Мои заказы</a>
        <a class="btn btn-outline mt-2" href="{{ route('catalog') }}">Каталог</a>
        @if(auth()->user()->role === 'admin')
            <a class="btn btn-dark mt-2" href="{{ route('admin.dashboard') }}">Админ-панель</a>
        @endif
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button class="btn btn-outline" type="submit">Выйти</button>
        </form>
    </div>
</section>
@endsection
