@extends('layouts.site')
@section('title','Восстановление пароля — PawTreats')
@section('content')
<div class="container"><form class="auth-box" method="POST" action="{{ route('password.email') }}">@csrf<h1>Восстановление пароля</h1><p class="muted">Введите email, и система отправит ссылку для сброса пароля.</p><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required><button class="btn mt-3" type="submit">Отправить ссылку</button></form></div>
@endsection
