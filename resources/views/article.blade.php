@extends('layouts.site')
@section('title', $article->meta_title ?: $article->title . ' — PawTreats')
@section('description', $article->meta_description ?: $article->excerpt)
@section('content')
<section class="container page-hero">
    <div class="eyebrow">Статья</div>
    <h1>{{ $article->title }}</h1>
    <p>{{ $article->excerpt }}</p>
</section>
<section class="container two-col">
    <div class="detail-card">
        <img src="{{ asset('assets/img/pets/dog_close.webp') }}" alt="{{ $article->title }}" style="border-radius:22px;margin-bottom:20px;width:100%;max-height:360px;object-fit:cover">
        {!! nl2br(e($article->content)) !!}
    </div>
    <aside class="cart-summary article-side-photo">
        <img src="{{ asset('assets/img/pets/cat_sleep.webp') }}" alt="Кот отдыхает">
        <h2>Каталог рядом</h2>
        <p class="muted">После чтения можно сразу подобрать лакомства под своего питомца.</p>
        <a class="btn" href="{{ route('catalog') }}">Перейти в каталог</a>
    </aside>
</section>
@endsection
