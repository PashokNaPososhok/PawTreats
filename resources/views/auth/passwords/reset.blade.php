@extends('layouts.site')
@section('title','Новый пароль — PawTreats')
@section('content')
<div class="container"><form class="auth-box" method="POST" action="{{ route('password.update') }}">@csrf<input type="hidden" name="token" value="{{ $token }}"><h1>Новый пароль</h1><label>Email</label><input type="email" name="email" value="{{ $email ?? old('email') }}" required><label>Пароль</label><input type="password" name="password" required><label>Повтор пароля</label><input type="password" name="password_confirmation" required><button class="btn mt-3" type="submit">Сохранить пароль</button></form></div>
@endsection
