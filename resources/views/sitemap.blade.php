<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ url('/') }}</loc></url>
    <url><loc>{{ route('catalog') }}</loc></url>
    <url><loc>{{ route('about') }}</loc></url>
    <url><loc>{{ route('contacts') }}</loc></url>
    <url><loc>{{ route('articles') }}</loc></url>
    <url><loc>{{ route('promotions') }}</loc></url>
    <url><loc>{{ route('reviews') }}</loc></url>
    <url><loc>{{ route('faq') }}</loc></url>
    @foreach($products as $product)<url><loc>{{ route('product.show',$product->slug) }}</loc></url>@endforeach
    @foreach($articles as $article)<url><loc>{{ route('articles.show',$article->slug) }}</loc></url>@endforeach
</urlset>
