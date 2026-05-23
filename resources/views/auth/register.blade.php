@extends('layouts.site')
@section('title', 'Регистрация — PawTreats')
@section('description', 'Регистрация покупателя в магазине PawTreats.')
@section('content')
<div class="container">
    <form class="auth-box" method="POST" action="{{ route('register') }}">
        @csrf
        <div class="eyebrow">Новый покупатель</div>
        <h1>Регистрация</h1>
        <p class="muted">Аккаунт нужен для оформления заказа, адреса доставки и истории покупок.</p>
        <label>Имя</label>
        <input name="name" value="{{ old('name') }}" required>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <label>Телефон</label>
        <input name="phone" value="{{ old('phone') }}" placeholder="8 (999) 000-00-00">
        <label>Город</label>
        <input name="city" value="{{ old('city') }}" placeholder="Москва">
        <label>Адрес доставки</label>
        <input name="address" value="{{ old('address') }}" placeholder="Улица, дом, квартира">
        <label>Пароль</label>
        <input type="password" name="password" required>
        <label>Повтор пароля</label>
        <input type="password" name="password_confirmation" required>
        <button class="btn mt-3" type="submit">Зарегистрироваться</button>
        <a class="btn btn-outline mt-2" href="{{ route('login') }}">Уже есть аккаунт</a>
    </form>
</div>
@endsection
