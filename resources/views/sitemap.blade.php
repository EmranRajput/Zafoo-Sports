<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc></url>
    <url><loc>{{ route('custom-services') }}</loc></url>
    <url><loc>{{ route('products.index') }}</loc></url>
    @foreach (array_keys(config('products')) as $slug)
        <url><loc>{{ route('products.show', $slug) }}</loc></url>
        @foreach (\App\Support\ProductPortfolio::forCategory($slug) as $design)
            <url><loc>{{ route('products.design', [$slug, $design['slug']]) }}</loc></url>
        @endforeach
    @endforeach
</urlset>
