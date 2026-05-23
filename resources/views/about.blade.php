@extends('layouts.site')
@section('title', 'О нас — PawTreats')
@section('description', 'История и миссия магазина PawTreats: натуральные лакомства для питомцев с понятным составом.')
@section('content')
<section class="container page-hero">
    <div class="eyebrow">О магазине</div>
    <h1>Мы за вкусные хвостики и спокойных хозяев</h1>
    <p>PawTreats появился как небольшой магазин для тех, кто хочет покупать питомцу лакомства без длинного списка непонятных добавок.</p>
</section>
<section class="container two-col">
    <div class="media-card"><img src="{{ asset('assets/img/pets/cat_gray.webp') }}" alt="Кот PawTreats"></div>
    <div class="detail-card">
        <h2>Наша миссия</h2>
        <p>Мы подбираем лакомства, которые удобно использовать каждый день: для дрессировки, поощрения, прогулок и домашнего ухода. Важны состав, качество, удобная упаковка и честное описание товара.</p>
        <p>Сайт сделан так, чтобы покупатель быстро нашёл нужный товар, добавил его в корзину и оформил заказ без лишнего лабиринта.</p>
        <div class="features mt-3" style="box-shadow:none;margin-top:20px">
            <div class="feature"><div class="feature-icon">🦴</div><div><h3>Отбор</h3><p>Только актуальные товары</p></div></div>
            <div class="feature"><div class="feature-icon">🛡️</div><div><h3>Безопасность</h3><p>CSRF, авторизация, роли</p></div></div>
        </div>
    </div>
</section>

<section class="section container pet-showcase about-photos">
    <div class="pet-photo-card">
        <img src="{{ asset('assets/img/pets/puppies.webp') }}" alt="Щенки на улице">
        <div><b>Маленьким питомцам</b><span>Мягкие лакомства и аккуратные порции.</span></div>
    </div>
    <div class="pet-photo-card">
        <img src="{{ asset('assets/img/pets/cat_sofa.webp') }}" alt="Кот дома">
        <div><b>Домашним котикам</b><span>Вкусняшки без лишней суеты.</span></div>
    </div>
    <div class="pet-photo-card">
        <img src="{{ asset('assets/img/pets/puppy_run.webp') }}" alt="Щенок бежит">
        <div><b>Активным хвостикам</b><span>Для прогулок, игр и дрессировки.</span></div>
    </div>
</section>

<section class="container seo-text">
    <h2>Как работает PawTreats</h2>
    <p>Покупатель выбирает лакомства в каталоге, использует поиск и фильтры, добавляет товары в корзину и оформляет заказ в личном кабинете. Администратор управляет товарами, категориями, заказами, статьями, акциями, отзывами и настройками сайта через отдельную панель.</p>
</section>
@endsection
