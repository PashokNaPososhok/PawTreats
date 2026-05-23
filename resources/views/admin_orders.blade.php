@extends('layouts.site')
@section('title','Заказы — Админка PawTreats')
@section('content')
<section class="container page-hero"><div class="eyebrow">Админка</div><h1>Заказы</h1></section>
<section class="container admin-layout">
@include('layouts.admin-sidebar')
<div class="admin-card">
<table class="table"><thead><tr><th>№</th><th>Клиент</th><th>Телефон</th><th>Сумма</th><th>Статус</th><th>Дата</th><th></th></tr></thead><tbody>
@foreach($orders as $order)
<tr><td>#{{ $order->id }}</td><td>{{ $order->customer_name }}</td><td>{{ $order->phone }}</td><td>{{ number_format($order->total_amount,0,'.',' ') }} ₽</td><td><span class="badge orange">{{ $order->status }}</span></td><td>{{ $order->created_at->format('d.m.Y H:i') }}</td><td><a class="btn btn-small btn-outline" href="{{ route('admin.orders.show',$order->id) }}">Открыть</a></td></tr>
@endforeach
</tbody></table><div class="pagination">{{ $orders->links() }}</div>
</div>
</section>
@endsection
