@extends('layouts.site')
@section('title', ($product->meta_title ?: $product->name . ' — PawTreats'))
@section('description', $product->meta_description ?: $product->short_description)
@section('schema')
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"Product","name":"{{ $product->name }}","image":"{{ asset(ltrim($product->image, '/')) }}","description":"{{ $product->short_description }}","offers":{"@type":"Offer","price":"{{ $product->price }}","priceCurrency":"RUB","availability":"https://schema.org/InStock"}}
</script>
@endsection
@section('content')
<section class="container page-hero">
    <div class="eyebrow">{{ optional($product->category)->name }}</div>
    <h1>{{ $product->name }}</h1>
    <p>{{ $product->short_description }}</p>
</section>
<section class="container product-detail">
    <div class="detail-image"><img src="{{ asset(ltrim($product->image, '/')) }}" alt="{{ $product->name }}"></div>
    <div class="detail-card">
        <div class="product-meta"><span>{{ $product->weight }}</span><span>{{ $product->pet_type }}</span><span>На складе: {{ $product->stock }}</span></div>
        <div class="price-xl">{{ number_format($product->price, 0, '.', ' ') }} ₽</div>
        @if($product->old_price)<p><del>{{ number_format($product->old_price, 0, '.', ' ') }} ₽</del></p>@endif
        <p>{{ $product->description }}</p>
        <h3>Состав</h3>
        <p>{{ $product->composition }}</p>
        <form method="POST" action="{{ route('cart.add', $product->id) }}">
            @csrf
            <div class="qty-row">
                <label for="quantity"><b>Количество</b></label>
                <input id="quantity" type="number" name="quantity" value="1" min="1">
            </div>
            <button class="btn" type="submit">Добавить в корзину</button>
            <a class="btn btn-outline" href="{{ route('catalog') }}">Назад в каталог</a>
        </form>
    </div>
</section>
@if($similar->count())
<section class="section container">
    <div class="section-head"><h2>Похожие товары</h2></div>
    <div class="product-grid">
        @foreach($similar as $product)
            @include('layouts.product-card', ['product' => $product])
        @endforeach
    </div>
</section>
@endif
@endsection
