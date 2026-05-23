@extends('layouts.site')
@section('title',($mode==='create'?'Добавить статью':'Редактировать статью').' — PawTreats')
@section('content')
<section class="container page-hero"><div class="eyebrow">Админка</div><h1>{{ $mode==='create'?'Добавить статью':'Редактировать статью' }}</h1></section>
<section class="container admin-layout">
@include('layouts.admin-sidebar')
<form class="admin-card" method="POST" enctype="multipart/form-data" action="{{ $mode==='create'?route('admin.articles.store'):route('admin.articles.update',$article->id) }}">@csrf
<div class="form-grid"><div><label>Заголовок</label><input name="title" value="{{ old('title',$article->title) }}" required></div><div><label>Slug</label><input name="slug" value="{{ old('slug',$article->slug) }}"></div><div><label>Дата</label><input type="date" name="published_at" value="{{ old('published_at',$article->published_at) }}"></div><div><label>Фото</label><input type="file" name="image"></div><div class="full"><label>Краткое описание</label><textarea name="excerpt">{{ old('excerpt',$article->excerpt) }}</textarea></div><div class="full"><label>Текст</label><textarea name="content" style="min-height:260px">{{ old('content',$article->content) }}</textarea></div><div class="full"><label>SEO Title</label><input name="meta_title" value="{{ old('meta_title',$article->meta_title) }}"></div><div class="full"><label>SEO Description</label><textarea name="meta_description">{{ old('meta_description',$article->meta_description) }}</textarea></div></div><button class="btn mt-3">Сохранить</button><a class="btn btn-outline mt-3" href="{{ route('admin.articles') }}">Назад</a></form>
</section>
@endsection
