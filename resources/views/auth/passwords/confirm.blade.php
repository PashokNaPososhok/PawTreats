@extends('layouts.site')
@section('title','Подтверждение пароля — PawTreats')
@section('content')
<div class="container"><form class="auth-box" method="POST" action="{{ route('password.confirm') }}">@csrf<h1>Подтверждение пароля</h1><label>Пароль</label><input type="password" name="password" required><button class="btn mt-3" type="submit">Подтвердить</button></form></div>
@endsection
