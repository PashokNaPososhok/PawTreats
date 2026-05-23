@extends('layouts.site')
@section('title', 'Полезные статьи — PawTreats')
@section('description', 'Советы по уходу, питанию и выбору лакомств для питомцев.')
@section('content')
<section class="container page-hero page-hero-photo">
    <div>
        <div class="eyebrow">Блог</div>
        <h1>Полезные статьи</h1>
        <p>Советы по питанию, уходу и выбору лакомств для собак и кошек.</p>
    </div>
    <img src="{{ asset('assets/img/pets/kitten_play.webp') }}" alt="Котёнок играет">
</section>
<section class="container">
    @php
        $articleImages = [
            'assets/img/pets/dog_close.webp',
            'assets/img/pets/cat_white.jpg',
            'assets/img/pets/dogs_walk.webp',
            'assets/img/pets/cat_sleep.webp',
        ];
    @endphp
    <div class="cards-grid">
        @foreach($articles as $article)
            @php $photo = $articleImages[$loop->index % count($articleImages)]; @endphp
            <article class="info-card">
                <img src="{{ asset($photo) }}" alt="{{ $article->title }}">
                <h3><a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a></h3>
                <p>{{ $article->excerpt }}</p>
            </article>
        @endforeach
    </div>
    <div class="pagination">{{ $articles->links() }}</div>
</section>
@endsection
