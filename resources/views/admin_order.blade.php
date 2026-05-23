@extends('layouts.site')
@section('title','Заказ №'.$order->id.' — PawTreats')
@section('content')
<section class="container page-hero"><div class="eyebrow">Админка</div><h1>Заказ №{{ $order->id }}</h1></section>
<section class="container admin-layout">
@include('layouts.admin-sidebar')
<div>
    <div class="admin-card">
        <div class="section-head"><div><h2>{{ $order->customer_name }}</h2><p>{{ $order->phone }} · {{ $order->email }}</p></div><span class="badge orange">{{ $order->status }}</span></div>
        <p><b>Адрес:</b> {{ $order->city }} {{ $order->address }}</p><p><b>Комментарий:</b> {{ $order->comment ?: 'нет' }}</p>
        <form method="POST" action="{{ route('admin.orders.status',$order->id) }}" class="form-grid">@csrf<div><label>Статус</label><select name="status"><option {{ $order->status=='Новый'?'selected':'' }}>Новый</option><option {{ $order->status=='В обработке'?'selected':'' }}>В обработке</option><option {{ $order->status=='Передан в доставку'?'selected':'' }}>Передан в доставку</option><option {{ $order->status=='Выполнен'?'selected':'' }}>Выполнен</option><option {{ $order->status=='Отменён'?'selected':'' }}>Отменён</option></select></div><div style="align-self:end"><button class="btn">Сохранить статус</button></div></form>
    </div>
    <div class="admin-card"><h2>Состав заказа</h2><table class="table"><thead><tr><th>Товар</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr></thead><tbody>@foreach($order->items as $item)<tr><td>{{ $item->product_name }}</td><td>{{ $item->quantity }}</td><td>{{ number_format($item->price,0,'.',' ') }} ₽</td><td>{{ number_format($item->subtotal,0,'.',' ') }} ₽</td></tr>@endforeach</tbody></table><h3>Итого: {{ number_format($order->total_amount,0,'.',' ') }} ₽</h3></div>
</div>
</section>
@endsection
