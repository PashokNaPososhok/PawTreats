<article class="product-card" itemscope itemtype="https://schema.org/Product">
    <a class="product-image" href="{{ route('product.show', $product->slug) }}">
        <img src="{{ asset(ltrim($product->image ?: '/assets/img/products/default-treat.png', '/')) }}" alt="{{ $product->name }}" itemprop="image">
    </a>
    <div class="product-body">
        <a class="product-title" href="{{ route('product.show', $product->slug) }}" itemprop="name">{{ $product->name }}</a>
        <p>{{ $product->short_description }}</p>
        <div class="product-meta">
            <span>{{ $product->weight }}</span>
            <span>{{ $product->pet_type }}</span>
        </div>
        <div class="product-bottom" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
            <div>
                @if($product->old_price)
                    <del>{{ number_format($product->old_price, 0, '.', ' ') }} ₽</del>
                @endif
                <strong itemprop="price">{{ number_format($product->price, 0, '.', ' ') }} ₽</strong>
                <meta itemprop="priceCurrency" content="RUB">
            </div>
            <form method="POST" action="{{ route('cart.add', $product->id) }}">
                @csrf
                <button class="add-cart-btn" type="submit">В корзину</button>
            </form>
        </div>
    </div>
</article>
