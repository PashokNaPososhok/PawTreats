@extends('layouts.site')
@section('title', 'Отзывы — PawTreats')
@section('description', 'Отзывы покупателей о магазине PawTreats и форма добавления нового отзыва.')
@section('content')
<section class="container page-hero page-hero-photo">
    <div>
        <div class="eyebrow">Отзывы</div>
        <h1>Что говорят покупатели</h1>
        <p>Отзывы проходят модерацию в админ-панели, поэтому на сайте остаются нормальные сообщения без мусора.</p>
    </div>
    <img src="{{ asset('assets/img/pets/cat_sofa.webp') }}" alt="Кот PawTreats">
</section>
<section class="container two-col">
    <div>
        <div class="cards-grid" style="grid-template-columns:1fr 1fr">
            @foreach($reviews as $review)
                <article class="info-card">
                    <div class="review-stars">{{ str_repeat('★', $review->rating) }}</div>
                    <h3>{{ $review->name }}</h3>
                    <p>{{ $review->text }}</p>
                </article>
            @endforeach
        </div>
        <div class="pagination">{{ $reviews->links() }}</div>
    </div>
    <form class="detail-card" method="POST" action="{{ route('reviews.store') }}">
        @csrf
        <h2>Добавить отзыв</h2>
        <label>Ваше имя</label>
        <input name="name" value="{{ old('name', auth()->check() ? auth()->user()->name : '') }}" required>
        <label>Оценка</label>
        <select name="rating" required>
            <option value="5">5 — отлично</option><option value="4">4 — хорошо</option><option value="3">3 — нормально</option><option value="2">2 — плохо</option><option value="1">1 — очень плохо</option>
        </select>
        <label>Текст</label>
        <textarea name="text" required>{{ old('text') }}</textarea>
        <button class="btn mt-3" type="submit">Отправить</button>
    </form>
</section>
@endsection
