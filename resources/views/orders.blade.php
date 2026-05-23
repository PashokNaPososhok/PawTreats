@extends('layouts.site')
@section('title', 'Мои заказы — PawTreats')
@section('description', 'История заказов пользователя PawTreats.')
@section('content')
<section class="container page-hero">
    <div class="eyebrow">История</div>
    <h1>Мои заказы</h1>
    <p>Здесь отображаются оформленные заказы и их текущий статус.</p>
</section>
<section class="container">
    @forelse($orders as $order)
        <article class="detail-card mt-3">
            <div class="section-head order-head">
                <div><h2>Заказ №{{ $order->id }}</h2><p>{{ $order->created_at->format('d.m.Y H:i') }}</p></div>
                <div class="order-status-actions">
                    <span class="badge orange">{{ $order->status }}</span>
                    @php($lockedStatuses = ['Выполнен', 'Завершён', 'Завершенный', 'Отменён'])
                    @if(!in_array($order->status, $lockedStatuses, true))
                        <form method="POST" action="{{ route('profile.orders.cancel', $order->id) }}" onsubmit="return confirm('Отменить заказ №{{ $order->id }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline btn-small" type="submit">Отменить заказ</button>
                        </form>
                    @endif
                </div>
            </div>
            <table class="table">
                <thead><tr><th>Товар</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr></thead>
                <tbody>
                @foreach($order->items as $item)
                    <tr><td>{{ $item->product_name }}</td><td>{{ $item->quantity }}</td><td>{{ number_format($item->price, 0, '.', ' ') }} ₽</td><td>{{ number_format($item->subtotal, 0, '.', ' ') }} ₽</td></tr>
                @endforeach
                </tbody>
            </table>
            <h3>Итого: {{ number_format($order->total_amount, 0, '.', ' ') }} ₽</h3>
        </article>
    @empty
        <div class="detail-card"><h2>Заказов пока нет</h2><p>Каталог уже ждёт, тихонько шурша пакетиками.</p><a class="btn" href="{{ route('catalog') }}">Перейти в каталог</a></div>
    @endforelse
    <div class="pagination">{{ $orders->links() }}</div>
</section>
@endsection
