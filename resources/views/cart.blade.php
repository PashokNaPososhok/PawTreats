@extends('layouts.site')
@section('title', 'Корзина — PawTreats')
@section('description', 'Корзина интернет-магазина PawTreats: редактирование количества и оформление заказа.')
@section('content')
<section class="container page-hero">
    <div class="eyebrow">Корзина</div>
    <h1>Ваш заказ</h1>
    <p>Проверьте количество товаров перед оформлением заказа.</p>
</section>
<section class="container two-col cart-page-layout">
    <div class="cart-table">
        @forelse($cart as $item)
            <div class="cart-item">
                <img src="{{ asset(ltrim($item['image'], '/')) }}" alt="{{ $item['name'] }}">
                <div>
                    <h3><a href="{{ route('product.show', $item['slug']) }}">{{ $item['name'] }}</a></h3>
                    <p class="muted">{{ number_format($item['price'], 0, '.', ' ') }} ₽ за шт.</p>
                </div>
                <form class="cart-qty-form" method="POST" action="{{ route('cart.update', $item['id']) }}">
                    @csrf @method('PATCH')
                    <label class="visually-hidden" for="quantity-{{ $item['id'] }}">Количество</label>
                    <input id="quantity-{{ $item['id'] }}" type="number" min="1" name="quantity" value="{{ $item['quantity'] }}" data-auto-submit>
                </form>
                <form class="cart-item-remove" method="POST" action="{{ route('cart.remove', $item['id']) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline btn-small" type="submit">Удалить</button>
                </form>
            </div>
        @empty
            <div class="detail-card"><h2>Корзина пустая</h2><p>Самое время заглянуть в каталог.</p><a class="btn" href="{{ route('catalog') }}">В каталог</a></div>
        @endforelse
    </div>
    <aside class="cart-summary">
        <h2>Итого</h2>
        <p class="price-xl">{{ number_format($total, 0, '.', ' ') }} ₽</p>
        @auth
            <a class="btn" href="{{ route('checkout') }}">Оформить заказ</a>
        @else
            <p class="muted">Для оформления заказа нужно войти или зарегистрироваться.</p>
            <a class="btn" href="{{ route('login') }}">Войти</a>
            <a class="btn btn-outline mt-2" href="{{ route('register') }}">Регистрация</a>
        @endauth
    </aside>
</section>
@endsection
