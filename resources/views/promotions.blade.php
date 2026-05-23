@extends('layouts.site')
@section('title', 'Акции — PawTreats')
@section('description', 'Скидки и специальные предложения магазина PawTreats.')
@section('content')
<section class="container page-hero">
    <div class="eyebrow">Акции</div>
    <h1>Скидки и предложения</h1>
    <p>Текущие акции магазина. Вкусняшки становятся ближе, кошелёк дышит ровнее.</p>
</section>
<section class="container">
    <div class="promo-grid">
        @foreach($promotions as $index => $promotion)
            <article class="promo-card {{ $index % 2 ? 'green' : '' }}">
                <div>
                    <div class="eyebrow">{{ $promotion->discount_label }}</div>
                    <h3>{{ $promotion->title }}</h3>
                    <p>{{ $promotion->description }}</p>
                    @if($promotion->ends_at)<p><b>До {{ \Carbon\Carbon::parse($promotion->ends_at)->format('d.m.Y') }}</b></p>@endif
                    <a class="btn btn-small" href="{{ route('catalog') }}">В каталог</a>
                </div>
                <img src="{{ asset(ltrim($promotion->image, '/')) }}" alt="{{ $promotion->title }}">
            </article>
        @endforeach
    </div>
    <div class="pagination">{{ $promotions->links() }}</div>
</section>
@endsection
