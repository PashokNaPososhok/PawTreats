@extends('layouts.site')
@section('title', 'FAQ — PawTreats')
@section('description', 'Часто задаваемые вопросы о заказах, доставке и лакомствах PawTreats.')
@section('content')
<section class="container page-hero">
    <div class="eyebrow">FAQ</div>
    <h1>Часто задаваемые вопросы</h1>
    <p>Короткие ответы на основные вопросы покупателей.</p>
</section>
<section class="container detail-card">
    <div class="faq-list">
        @foreach($faqs as $faq)
            <details class="faq-item">
                <summary>{{ $faq->question }}</summary>
                <p>{{ $faq->answer }}</p>
            </details>
        @endforeach
    </div>
</section>
@endsection
