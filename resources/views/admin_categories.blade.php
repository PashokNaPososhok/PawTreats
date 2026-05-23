@extends('layouts.site')
@section('title','Категории — Админка PawTreats')
@section('content')
<section class="container page-hero"><div class="eyebrow">Админка</div><h1>Категории товаров</h1></section>
<section class="container admin-layout">
@include('layouts.admin-sidebar')
<div>
    <form class="admin-card" method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <h2>Добавить категорию</h2>
        <div class="form-grid"><div><label>Название</label><input name="name" required></div><div><label>SEO Title</label><input name="meta_title"></div><div class="full"><label>Описание</label><textarea name="description"></textarea></div><div class="full"><label>SEO Description</label><textarea name="meta_description"></textarea></div></div>
        <button class="btn mt-3">Добавить</button>
    </form>
    <div class="admin-card">
        <h2>Список категорий</h2>
        @foreach($categories as $category)
            <form class="info-card mt-2" method="POST" action="{{ route('admin.categories.update',$category->id) }}">
                @csrf
                <div class="form-grid">
                    <div><label>Название</label><input name="name" value="{{ $category->name }}" required></div>
                    <div><label>Slug</label><input name="slug" value="{{ $category->slug }}"></div>
                    <div class="full"><label>Описание</label><textarea name="description">{{ $category->description }}</textarea></div>
                    <div><label>SEO Title</label><input name="meta_title" value="{{ $category->meta_title }}"></div>
                    <div><label>Товаров</label><input value="{{ $category->products_count }}" disabled></div>
                    <div class="full"><label>SEO Description</label><textarea name="meta_description">{{ $category->meta_description }}</textarea></div>
                </div>
                <div class="actions mt-2"><button class="btn btn-small">Сохранить</button>
            </form>
            <form method="POST" action="{{ route('admin.categories.destroy',$category->id) }}">@csrf @method('DELETE')<button class="btn btn-small btn-outline" onclick="return confirm('Удалить категорию?')">Удалить</button></form></div>
        @endforeach
    </div>
</div>
</section>
@endsection
