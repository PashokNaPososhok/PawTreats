@extends('layouts.site')
@section('title','Админ-панель — PawTreats')
@section('content')
<section class="container page-hero"><div class="eyebrow">Админ-панель</div><h1>Панель управления</h1><p>Короткая статистика продаж, заказов и активности пользователей.</p></section>
<section class="container admin-layout">
    @include('layouts.admin-sidebar')
    <div>
        <div class="stats-grid">
            <div class="stat"><span>Товары</span><b>{{ $stats['products'] }}</b></div>
            <div class="stat"><span>Заказы</span><b>{{ $stats['orders'] }}</b></div>
            <div class="stat"><span>Пользователи</span><b>{{ $stats['users'] }}</b></div>
            <div class="stat"><span>Отзывы</span><b>{{ $stats['reviews'] }}</b></div>
            <div class="stat"><span>Продажи</span><b>{{ number_format($stats['sales'],0,'.',' ') }} ₽</b></div>
        </div>
        <div class="admin-card mt-3">
            <div class="section-head"><h2>Последние заказы</h2><a class="link-more" href="{{ route('admin.orders') }}">Все заказы →</a></div>
            <table class="table"><thead><tr><th>№</th><th>Клиент</th><th>Сумма</th><th>Статус</th><th>Дата</th></tr></thead><tbody>
            @foreach($orders as $order)
                <tr><td><a href="{{ route('admin.orders.show',$order->id) }}">#{{ $order->id }}</a></td><td>{{ $order->customer_name }}</td><td>{{ number_format($order->total_amount,0,'.',' ') }} ₽</td><td><span class="badge orange">{{ $order->status }}</span></td><td>{{ $order->created_at->format('d.m.Y') }}</td></tr>
            @endforeach
            </tbody></table>
        </div>
    </div>
</section>
@endsection
