@extends('layouts.site')
@section('title', 'Оформление заказа — PawTreats')
@section('description', 'Оформление заказа в интернет-магазине PawTreats.')
@section('content')
<section class="container page-hero">
    <div class="eyebrow">Оформление</div>
    <h1>Куда отправить вкусности?</h1>
    <p>Заполните контактные данные. После оформления менеджер свяжется с вами для подтверждения.</p>
</section>
<section class="container two-col">
    <form class="detail-card" method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <div class="form-grid">
            <div><label>Имя</label><input name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required></div>
            <div><label>Телефон</label><input name="phone" value="{{ old('phone', auth()->user()->phone) }}" required></div>
            <div><label>Email</label><input name="email" value="{{ old('email', auth()->user()->email) }}"></div>
            <div><label>Город</label><input name="city" value="{{ old('city', auth()->user()->city) }}"></div>
            <div class="full"><label>Адрес доставки</label><input name="address" value="{{ old('address', auth()->user()->address) }}"></div>
            <div class="full"><label>Комментарий</label><textarea name="comment" placeholder="Например: позвонить за час до доставки">{{ old('comment') }}</textarea></div>
        </div>
        <button class="btn mt-3" type="submit">Подтвердить заказ</button>
    </form>
    <aside class="cart-summary">
        <h2>Состав заказа</h2>
        @foreach($cart as $item)
            <p><b>{{ $item['name'] }}</b><br><span class="muted">{{ $item['quantity'] }} × {{ number_format($item['price'], 0, '.', ' ') }} ₽</span></p>
        @endforeach
        <hr>
        <p class="price-xl">{{ number_format($total, 0, '.', ' ') }} ₽</p>
    </aside>
</section>
@endsection
