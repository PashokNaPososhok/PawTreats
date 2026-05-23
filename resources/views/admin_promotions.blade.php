@extends('layouts.site')
@section('title','Акции — Админка PawTreats')
@section('content')
<section class="container page-hero"><div class="eyebrow">Админка</div><h1>Акции</h1></section>
<section class="container admin-layout">
@include('layouts.admin-sidebar')
<div class="admin-card"><div class="section-head"><h2>Акции</h2><a class="btn btn-small" href="{{ route('admin.promotions.create') }}">Добавить</a></div><table class="table"><thead><tr><th>Название</th><th>Скидка</th><th>Период</th><th>Статус</th><th></th></tr></thead><tbody>@foreach($promotions as $promotion)<tr><td>{{ $promotion->title }}<br><small>{{ $promotion->slug }}</small></td><td>{{ $promotion->discount_label }}</td><td>{{ $promotion->starts_at }} — {{ $promotion->ends_at }}</td><td><span class="badge {{ $promotion->is_active?'green':'' }}">{{ $promotion->is_active?'Активна':'Скрыта' }}</span></td><td class="actions"><a class="btn btn-small btn-outline" href="{{ route('admin.promotions.edit',$promotion->id) }}">Ред.</a><form method="POST" action="{{ route('admin.promotions.destroy',$promotion->id) }}">@csrf @method('DELETE')<button class="btn btn-small btn-outline" onclick="return confirm('Удалить акцию?')">Удалить</button></form></td></tr>@endforeach</tbody></table><div class="pagination">{{ $promotions->links() }}</div></div>
</section>
@endsection
