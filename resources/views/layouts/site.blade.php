@php
    try {
        $settings = \App\Models\SiteSetting::pluck('value', 'key')->toArray();
        $headerCategories = \App\Models\Category::orderBy('name')->take(5)->get();
    } catch (\Throwable $e) {
        $settings = [];
        $headerCategories = collect();
    }
    $cart = session('cart', []);
    $cartCount = 0;
    $cartTotal = 0;
    foreach ($cart as $cartItem) {
        $cartCount += $cartItem['quantity'];
        $cartTotal += $cartItem['price'] * $cartItem['quantity'];
    }
    $sitePhone = $settings['manager_phone'] ?? '8 (800) 555-45-67';
    $telPhone = preg_replace('/[^0-9+]/', '', $sitePhone);
@endphp
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $settings['meta_title'] ?? 'PawTreats — лакомства для питомцев')</title>
    <meta name="description" content="@yield('description', $settings['meta_description'] ?? 'Интернет-магазин натуральных лакомств для собак и кошек PawTreats.')">
    <link rel="icon" href="{{ asset('assets/img/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('assets/css/pawtreats.css') }}?v=6">
    @yield('schema')
</head>
<body class="{{ request()->is('admin*') ? 'admin-page' : '' }}">
<div class="page-shell">
    <header class="site-header">
        <div class="container header-main">
            <a class="logo" href="{{ route('home') }}" aria-label="PawTreats">
                <span class="logo-mark">🐾</span>
                <span><b>Paw<span>Treats</span></b><small>лакомства для питомцев</small></span>
            </a>

            <button class="mobile-menu-toggle" type="button" aria-controls="mobileMenu" aria-expanded="false">
                <span>Меню</span>
                <b>☰</b>
            </button>

            <form class="search header-search" action="{{ route('catalog') }}" method="GET">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Поиск по товарам...">
                <button type="submit" aria-label="Найти">⌕</button>
            </form>

            <div class="header-actions">
                @guest
                    <a class="icon-link" href="{{ route('login') }}" title="Вход">👤</a>
                @else
                    <a class="icon-link" href="{{ route('profile') }}" title="Личный кабинет">👤</a>
                @endguest
                <a class="cart-link" href="{{ route('cart') }}">
                    <span class="cart-icon">🛒</span>
                    <span>
                        <b>Корзина</b>
                        <small>{{ number_format($cartTotal, 0, '.', ' ') }} ₽</small>
                    </span>
                    @if($cartCount > 0)<em>{{ $cartCount }}</em>@endif
                </a>
            </div>
        </div>

        <div class="mobile-menu-panel" id="mobileMenu">
            <div class="container nav-row">
            <nav class="main-nav">
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">О нас</a>
                <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog') || request()->routeIs('product.show') ? 'active' : '' }}">Каталог</a>
                <a href="{{ route('articles') }}" class="{{ request()->routeIs('articles*') ? 'active' : '' }}">Полезные статьи</a>
                <a href="{{ route('promotions') }}" class="{{ request()->routeIs('promotions') ? 'active' : '' }}">Акции</a>
                <a href="{{ route('reviews') }}" class="{{ request()->routeIs('reviews') ? 'active' : '' }}">Отзывы</a>
                <a href="{{ route('faq') }}" class="{{ request()->routeIs('faq') ? 'active' : '' }}">FAQ</a>
                <a href="{{ route('contacts') }}" class="{{ request()->routeIs('contacts') ? 'active' : '' }}">Контакты</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="admin-nav-link">Админка</a>
                    @endif
                @endauth
            </nav>
            <a class="call-pill" href="tel:{{ $telPhone }}">📞 Позвонить</a>
            </div>
        </div>
    </header>

    <main>
        @if(session('success'))
            <div class="container"><div class="alert success">{{ session('success') }}</div></div>
        @endif
        @if($errors->any())
            <div class="container"><div class="alert error">Проверьте поля формы. {{ $errors->first() }}</div></div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <a class="logo footer-logo" href="{{ route('home') }}"><span class="logo-mark">🐾</span><span><b>Paw<span>Treats</span></b><small>лакомства для питомцев</small></span></a>
                <p>Натуральные лакомства для собак и кошек. Отбираем составы бережно, как будто покупаем для своих хвостиков.</p>
            </div>
            <div>
                <h4>Покупателям</h4>
                <a href="{{ route('catalog') }}">Каталог</a>
                <a href="{{ route('cart') }}">Корзина</a>
                <a href="{{ route('promotions') }}">Акции</a>
                <a href="{{ route('faq') }}">FAQ</a>
            </div>
            <div>
                <h4>Компания</h4>
                <a href="{{ route('about') }}">О нас</a>
                <a href="{{ route('articles') }}">Полезные статьи</a>
                <a href="{{ route('reviews') }}">Отзывы</a>
                <a href="{{ route('contacts') }}">Контакты</a>
            </div>
            <div>
                <h4>Контакты</h4>
                <p>{{ $settings['address'] ?? 'г. Москва, ул. Лапкина, 15' }}</p>
                <p>{{ $sitePhone }}</p>
                <p>{{ $settings['email'] ?? 'info@pawtreats.ru' }}</p>
            </div>
        </div>
        <div class="container footer-bottom">© {{ date('Y') }} PawTreats. Учебный интернет-магазин.</div>
    </footer>
</div>
<a class="floating-call" href="tel:{{ $telPhone }}" aria-label="Позвонить менеджеру">📞</a>
<script src="{{ asset('assets/js/pawtreats.js') }}?v=6"></script>
</body>
</html>
