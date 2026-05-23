@extends('layouts.site')
@section('title','Статьи — Админка PawTreats')
@section('content')
<section class="container page-hero"><div class="eyebrow">Админка</div><h1>Полезные статьи</h1></section>
<section class="container admin-layout">
@include('layouts.admin-sidebar')
<div class="admin-card"><div class="section-head"><h2>Статьи</h2><a class="btn btn-small" href="{{ route('admin.articles.create') }}">Добавить</a></div><table class="table"><thead><tr><th>Название</th><th>Дата</th><th>SEO</th><th></th></tr></thead><tbody>@foreach($articles as $article)<tr><td>{{ $article->title }}<br><small>{{ $article->slug }}</small></td><td>{{ $article->published_at }}</td><td>{{ $article->meta_title ? 'есть' : 'нет' }}</td><td class="actions"><a class="btn btn-small btn-outline" href="{{ route('admin.articles.edit',$article->id) }}">Ред.</a><form method="POST" action="{{ route('admin.articles.destroy',$article->id) }}">@csrf @method('DELETE')<button class="btn btn-small btn-outline" onclick="return confirm('Удалить статью?')">Удалить</button></form></td></tr>@endforeach</tbody></table><div class="pagination">{{ $articles->links() }}</div></div>
</section>
@endsection
