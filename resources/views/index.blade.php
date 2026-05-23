@extends('layouts.site')

@section('title', 'PawTreats — натуральные лакомства для питомцев')
@section('description', 'Современный магазин натуральных лакомств для собак и кошек: каталог, акции, отзывы, полезные статьи и быстрый заказ.')

@section('schema')
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"Store","name":"PawTreats","description":"Магазин натуральных лакомств для питомцев","telephone":"8 (800) 555-45-67","url":"{{ url('/') }}"}
</script>
@endsection

@section('content')
<section class="container hero">
    <div class="hero-inner">
        <div>
            <div class="eyebrow">Натурально и вкусно</div>
            <h1>Лакомства для счастливых питомцев</h1>
            <p>Отборные ингредиенты, бережная сушка и любовь в каждой упаковке. Без лишней химии, зато с большим хвостовым одобрением.</p>
            <div class="hero-actions">
                <a class="btn" href="{{ route('catalog') }}">Перейти в каталог →</a>
                <a class="btn btn-outline" href="{{ route('promotions') }}">Смотреть акции</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="{{ asset('assets/img/pets/happy_corgi.webp') }}" alt="Счастливый питомец PawTreats">
            <div class="hero-badge"><div><span>100%</span>натурально</div></div>
        </div>
    </div>
</section>

<section class="container features" aria-label="Преимущества магазина">
    <div class="feature"><div class="feature-icon">🌿</div><div><h3>100% натурально</h3><p>Только понятные ингредиенты</p></div></div>
    <div class="feature"><div class="feature-icon">🧡</div><div><h3>Любовь и забота</h3><p>Выбираем лучшее для питомцев</p></div></div>
    <div class="feature"><div class="feature-icon">🚚</div><div><h3>Быстрая доставка</h3><p>Доставим заказ по России</p></div></div>
    <div class="feature"><div class="feature-icon">⭐</div><div><h3>Контроль качества</h3><p>Проверяем каждую партию</p></div></div>
</section>

<section class="section container pet-showcase">
    <div class="pet-photo-card big">
        <img src="{{ asset('assets/img/pets/cat_sleep.webp') }}" alt="Кот отдыхает дома">
        <div><b>Для спокойных домашних любимцев</b><span>Лакомства для кошек и собак на каждый день.</span></div>
    </div>
    <div class="pet-photo-card">
        <img src="{{ asset('assets/img/pets/kitten_play.webp') }}" alt="Котёнок играет">
        <div><b>Для маленьких исследователей</b><span>Мягкие вкусы и понятный состав.</span></div>
    </div>
    <div class="pet-photo-card">
        <img src="{{ asset('assets/img/pets/dog_look.webp') }}" alt="Собака смотрит вверх">
        <div><b>Для прогулок и дрессировки</b><span>Удобно брать с собой.</span></div>
    </div>
</section>

<section class="section container">
    <div class="section-head">
        <div><h2>Популярные товары</h2><p>То, что чаще всего выбирают заботливые хозяева.</p></div>
        <a class="link-more" href="{{ route('catalog') }}">Смотреть все →</a>
    </div>
    <div class="product-grid">
        @foreach($products as $product)
            @include('layouts.product-card', ['product' => $product])
        @endforeach
    </div>
</section>

<section class="container promo-grid">
    @foreach($promotions as $index => $promotion)
        <article class="promo-card {{ $index % 2 ? 'green' : '' }}">
            <div>
                <div class="eyebrow">{{ $promotion->discount_label }}</div>
                <h3>{{ $promotion->title }}</h3>
                <p>{{ $promotion->excerpt }}</p>
                <a class="btn btn-small" href="{{ route('promotions') }}">Подробнее</a>
            </div>
            <img src="{{ asset(ltrim($promotion->image, '/')) }}" alt="{{ $promotion->title }}">
        </article>
    @endforeach
</section>

<section class="section container about-mini">
    <img src="{{ asset('assets/img/pets/dogs_walk.webp') }}" alt="Питомцы PawTreats">
    <div class="text-block">
        <div class="eyebrow">О нас</div>
        <h2>Мы любим питомцев так же, как и вы</h2>
        <p>PawTreats — магазин лакомств для собак и кошек. Мы сделали сайт простым: выбрал товар, положил в корзину, оформил заказ, а менеджер уже связывается и уточняет детали.</p>
        <p>В каталоге есть лакомства для дрессировки, ежедневного поощрения, ухода за зубами и спокойных вечерних “вкусняшных переговоров”.</p>
        <a class="btn btn-outline" href="{{ route('about') }}">Узнать больше</a>
    </div>
</section>

<section class="section container">
    <div class="section-head">
        <div><h2>Полезные статьи</h2><p>Короткие советы по питанию и уходу.</p></div>
        <a class="link-more" href="{{ route('articles') }}">Смотреть все →</a>
    </div>
    <div class="cards-grid">
        @foreach($articles as $article)
            <article class="info-card">
                <img src="{{ asset(ltrim($article->image, '/')) }}" alt="{{ $article->title }}">
                <h3><a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a></h3>
                <p>{{ $article->excerpt }}</p>
            </article>
        @endforeach
    </div>
</section>

<section class="section container two-col">
    <div class="detail-card">
        <div class="section-head"><h2>Отзывы</h2><a class="link-more" href="{{ route('reviews') }}">Все отзывы →</a></div>
        @foreach($reviews as $review)
            <div class="info-card mt-2">
                <div class="review-stars">{{ str_repeat('★', $review->rating) }}</div>
                <h3>{{ $review->name }}</h3>
                <p>{{ $review->text }}</p>
            </div>
        @endforeach
    </div>
    <div class="detail-card">
        <div class="section-head"><h2>FAQ</h2><a class="link-more" href="{{ route('faq') }}">Все вопросы →</a></div>
        <div class="faq-list">
            @foreach($faqs as $faq)
                <details class="faq-item">
                    <summary>{{ $faq->question }}</summary>
                    <p>{{ $faq->answer }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endsection
