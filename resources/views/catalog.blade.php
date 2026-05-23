@extends('layouts.site')
@section('title', 'Каталог лакомств — PawTreats')
@section('description', 'Каталог лакомств для собак и кошек с поиском, категориями и фильтрами.')
@section('content')
<section class="container page-hero">
    <div class="eyebrow">Каталог</div>
    <h1>Лакомства для питомцев</h1>
    <p>Выберите вкусняшки по категории, типу питомца и цене. Всё аккуратно разложено по полочкам, как пакетики в шкафу перед большой прогулкой.</p>
</section>

<section class="container catalog-layout">
    <aside class="filter-panel">
        <h3>Фильтры</h3>
        <form method="GET" action="{{ route('catalog') }}">
            @if(request('q'))
                <input type="hidden" name="q" value="{{ request('q') }}">
            @endif
            @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif

            <label>Категория</label>
            <select name="category">
                <option value="">Все категории</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>

            <label>Для кого</label>
            <select name="pet_type">
                <option value="">Все питомцы</option>
                @foreach($petTypes as $petType)
                    <option value="{{ $petType }}" {{ request('pet_type') === $petType ? 'selected' : '' }}>{{ $petType }}</option>
                @endforeach
            </select>

            <label>Цена</label>
            <div class="price-filter-grid">
                <input name="min_price" type="number" value="{{ request('min_price') }}" placeholder="От">
                <input name="max_price" type="number" value="{{ request('max_price') }}" placeholder="До">
            </div>

            <button class="btn mt-3" type="submit">Показать</button>
            <a class="btn btn-outline mt-2" href="{{ route('catalog') }}">Сбросить</a>
        </form>
        <div class="seo-text" style="padding:16px;margin-top:18px">
            <b>SEO:</b> чистые ссылки, мета-теги, микроразметка товаров и адаптивная сетка.
        </div>
    </aside>

    <div class="catalog-content">
        <div class="catalog-top-line">
            <div>
                <b>Найдено товаров: {{ $products->total() }}</b>
                @if(request('q'))
                    <p>Поиск: “{{ request('q') }}”</p>
                @else
                    <p>Можно отсортировать товары по цене или названию.</p>
                @endif
            </div>

            <form class="sort-form" method="GET" action="{{ route('catalog') }}">
                @foreach(request()->except(['sort', 'page']) as $key => $value)
                    @if(is_array($value))
                        @foreach($value as $one)
                            <input type="hidden" name="{{ $key }}[]" value="{{ $one }}">
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach

                <label for="sort">Сортировка</label>
                <select id="sort" name="sort" onchange="this.form.submit()">
                    <option value="new" {{ $sort === 'new' ? 'selected' : '' }}>Сначала новые</option>
                    <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Цена: ниже</option>
                    <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Цена: выше</option>
                    <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Название: А-Я</option>
                    <option value="name_desc" {{ $sort === 'name_desc' ? 'selected' : '' }}>Название: Я-А</option>
                </select>
            </form>
        </div>

        <div class="product-grid">
            @forelse($products as $product)
                @include('layouts.product-card', ['product' => $product])
            @empty
                <div class="detail-card"><h2>Ничего не найдено</h2><p>Попробуйте изменить фильтры.</p></div>
            @endforelse
        </div>
        <div class="pagination">{{ $products->links() }}</div>
    </div>
</section>
@endsection
