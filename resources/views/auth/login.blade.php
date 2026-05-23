@extends('layouts.site')
@section('title', 'Вход — PawTreats')
@section('description', 'Вход в личный кабинет PawTreats.')
@section('content')
<div class="container">
    <form class="auth-box" method="POST" action="{{ route('login') }}">
        @csrf
        <div class="eyebrow">Личный кабинет</div>
        <h1>Вход</h1>
        <p class="muted">Войдите, чтобы оформить заказ и смотреть историю покупок.</p>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        <label>Пароль</label>
        <input type="password" name="password" required>
        <label class="check-row mt-2"><input type="checkbox" name="remember"> Запомнить меня</label>
        <button class="btn mt-3" type="submit">Войти</button>
        <a class="btn btn-outline mt-2" href="{{ route('register') }}">Создать аккаунт</a>
    </form>
</div>
@endsection
