@extends('layouts.site')
@section('title','Отзывы — Админка PawTreats')
@section('content')
<section class="container page-hero"><div class="eyebrow">Админка</div><h1>Отзывы</h1><p>Модерация и удаление отзывов покупателей.</p></section>
<section class="container admin-layout">
@include('layouts.admin-sidebar')
<div class="admin-card"><table class="table"><thead><tr><th>Имя</th><th>Оценка</th><th>Текст</th><th>Статус</th><th></th></tr></thead><tbody>@foreach($reviews as $review)<tr><td>{{ $review->name }}</td><td>{{ $review->rating }}/5</td><td>{{ $review->text }}</td><td><span class="badge {{ $review->is_approved?'green':'orange' }}">{{ $review->is_approved?'Опубликован':'На модерации' }}</span></td><td class="actions"><form method="POST" action="{{ route('admin.reviews.approve',$review->id) }}">@csrf<button class="btn btn-small btn-outline">{{ $review->is_approved?'Скрыть':'Одобрить' }}</button></form><form method="POST" action="{{ route('admin.reviews.destroy',$review->id) }}">@csrf @method('DELETE')<button class="btn btn-small btn-outline" onclick="return confirm('Удалить отзыв?')">Удалить</button></form></td></tr>@endforeach</tbody></table><div class="pagination">{{ $reviews->links() }}</div></div>
</section>
@endsection
