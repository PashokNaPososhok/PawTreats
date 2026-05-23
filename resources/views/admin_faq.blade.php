@extends('layouts.site')
@section('title','FAQ — Админка PawTreats')
@section('content')
<section class="container page-hero"><div class="eyebrow">Админка</div><h1>FAQ</h1></section>
<section class="container admin-layout">
@include('layouts.admin-sidebar')
<div>
<form class="admin-card" method="POST" action="{{ route('admin.faq.store') }}">@csrf<h2>Добавить вопрос</h2><div class="form-grid"><div><label>Вопрос</label><input name="question" required></div><div><label>Порядок</label><input type="number" name="sort_order" value="0"></div><div class="full"><label>Ответ</label><textarea name="answer" required></textarea></div></div><button class="btn mt-3">Добавить</button></form>
<div class="admin-card"><h2>Список вопросов</h2>@foreach($faqs as $faq)<form class="info-card mt-2" method="POST" action="{{ route('admin.faq.update',$faq->id) }}">@csrf<div class="form-grid"><div><label>Вопрос</label><input name="question" value="{{ $faq->question }}" required></div><div><label>Порядок</label><input type="number" name="sort_order" value="{{ $faq->sort_order }}"></div><div class="full"><label>Ответ</label><textarea name="answer">{{ $faq->answer }}</textarea></div><label class="check-row"><input type="checkbox" name="is_active" value="1" {{ $faq->is_active?'checked':'' }}> Активен</label></div><div class="actions mt-2"><button class="btn btn-small">Сохранить</button></form><form method="POST" action="{{ route('admin.faq.destroy',$faq->id) }}">@csrf @method('DELETE')<button class="btn btn-small btn-outline" onclick="return confirm('Удалить вопрос?')">Удалить</button></form></div>@endforeach</div>
</div>
</section>
@endsection
