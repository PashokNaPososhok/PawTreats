@extends('layouts.site')
@section('title', ($mode === 'create' ? 'Добавить товар' : 'Редактировать товар') . ' — PawTreats')
@section('content')
<section class="container page-hero"><div class="eyebrow">Админка</div><h1>{{ $mode === 'create' ? 'Добавить товар' : 'Редактировать товар' }}</h1></section>
<section class="container admin-layout">
@include('layouts.admin-sidebar')
<form class="admin-card" method="POST" enctype="multipart/form-data" action="{{ $mode === 'create' ? route('admin.products.store') : route('admin.products.update',$product->id) }}">
@csrf
<div class="form-grid">
    <div><label>Название</label><input name="name" value="{{ old('name',$product->name) }}" required></div>
    <div><label>Slug</label><input name="slug" value="{{ old('slug',$product->slug) }}" placeholder="создаётся автоматически"></div>
    <div><label>Категория</label><select name="category_id"><option value="">Без категории</option>@foreach($categories as $category)<option value="{{ $category->id }}" {{ old('category_id',$product->category_id)==$category->id?'selected':'' }}>{{ $category->name }}</option>@endforeach</select></div>
    <div><label>Для кого</label><input name="pet_type" value="{{ old('pet_type',$product->pet_type ?: 'Собаки') }}" required></div>
    <div><label>Цена</label><input type="number" step="0.01" name="price" value="{{ old('price',$product->price) }}" required></div>
    <div><label>Старая цена</label><input type="number" step="0.01" name="old_price" value="{{ old('old_price',$product->old_price) }}"></div>
    <div><label>Вес</label><input name="weight" value="{{ old('weight',$product->weight) }}"></div>
    <div><label>Остаток</label><input type="number" name="stock" value="{{ old('stock',$product->stock ?: 10) }}" required></div>
    <div class="full"><label>Краткое описание</label><input name="short_description" value="{{ old('short_description',$product->short_description) }}"></div>
    <div class="full"><label>Полное описание</label><textarea name="description">{{ old('description',$product->description) }}</textarea></div>
    <div class="full"><label>Состав</label><textarea name="composition">{{ old('composition',$product->composition) }}</textarea></div>
    <div><label>Фото</label><input type="file" name="image"></div>
    <div><label>Текущее фото</label>@if($product->image)<img src="{{ asset(ltrim($product->image,'/')) }}" style="height:90px;object-fit:contain" alt="">@endif</div>
    <div class="full"><label>SEO Title</label><input name="meta_title" value="{{ old('meta_title',$product->meta_title) }}"></div>
    <div class="full"><label>SEO Description</label><textarea name="meta_description">{{ old('meta_description',$product->meta_description) }}</textarea></div>
    <label class="check-row"><input type="checkbox" name="is_popular" {{ old('is_popular',$product->is_popular) ? 'checked' : '' }}> Популярный</label>
    <label class="check-row"><input type="checkbox" name="is_active" {{ old('is_active',$product->exists ? $product->is_active : true) ? 'checked' : '' }}> Активен</label>
</div>
<button class="btn mt-3" type="submit">Сохранить</button><a class="btn btn-outline mt-3" href="{{ route('admin.products') }}">Назад</a>
</form>
</section>
@endsection
