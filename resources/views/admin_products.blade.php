@extends('layouts.site')
@section('title','Товары — Админка PawTreats')
@section('content')
<section class="container page-hero"><div class="eyebrow">Админка</div><h1>Управление товарами</h1><p>Добавление, редактирование, удаление товаров и SEO-данные.</p></section>
<section class="container admin-layout">
@include('layouts.admin-sidebar')
<div class="admin-card">
    <div class="section-head"><h2>Товары</h2><a class="btn btn-small" href="{{ route('admin.products.create') }}">Добавить товар</a></div>
    <table class="table"><thead><tr><th>Фото</th><th>Название</th><th>Категория</th><th>Цена</th><th>Склад</th><th>Статус</th><th></th></tr></thead><tbody>
    @foreach($products as $product)
        <tr><td><img src="{{ asset(ltrim($product->image,'/')) }}" style="width:56px;height:56px;object-fit:contain" alt=""></td><td>{{ $product->name }}<br><small>{{ $product->slug }}</small></td><td>{{ optional($product->category)->name }}</td><td>{{ number_format($product->price,0,'.',' ') }} ₽</td><td>{{ $product->stock }}</td><td><span class="badge {{ $product->is_active ? 'green' : '' }}">{{ $product->is_active ? 'Активен' : 'Скрыт' }}</span></td><td class="actions"><a class="btn btn-small btn-outline" href="{{ route('admin.products.edit',$product->id) }}">Ред.</a><form method="POST" action="{{ route('admin.products.destroy',$product->id) }}">@csrf @method('DELETE')<button class="btn btn-small btn-outline" onclick="return confirm('Удалить товар?')">Удалить</button></form></td></tr>
    @endforeach
    </tbody></table><div class="pagination">{{ $products->links() }}</div>
</div>
</section>
@endsection
