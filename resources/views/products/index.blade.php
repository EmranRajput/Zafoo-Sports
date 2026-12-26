@php
    $products = config('products');
    $description = 'Browse custom football and basketball uniforms, team warmups, varsity jackets and training apparel from Zafoo Sports in Sialkot, Pakistan.';
@endphp

<x-content-page title="Custom Teamwear and Apparel" :description="$description"
                :image="asset('media/products/football-uniforms.webp')" :image-alt="$products['football-uniforms']['alt']">
    <section class="services-intro products-intro" id="home" aria-labelledby="products-title">
        <p class="services-kicker">Products</p>
        <h1 id="products-title">Apparel We <mark>Manufacture</mark></h1>
        <p class="services-summary">Zafoo Sports makes custom football and basketball uniforms, hoodies, joggers and varsity jackets in Sialkot, Pakistan. Complete your collection with T-shirts, polos, sweatshirts, shorts, leggings and tank tops in your team colors.</p>
        <a class="service-button" href="#request-quote">Get a Quote <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg></a>
    </section>

    <section class="product-browser" aria-labelledby="browse-title">
        <h2 id="browse-title">Browse by product</h2>
        <p>Choose a product to explore fits, fabrics and branding options. Orders start at 50 pieces per style.</p>
        <ul class="product-grid" role="list">
            @foreach ($products as $slug => $product)
                <li>
                    <a href="{{ route('products.show', $slug) }}" wire:navigate>
                        <img src="{{ asset('media/products/'.$slug.'.webp') }}"
                             srcset="{{ asset('media/products/'.$slug.'-sm.webp') }} 360w, {{ asset('media/products/'.$slug.'-card.webp') }} 480w, {{ asset('media/products/'.$slug.'.webp') }} 720w"
                             sizes="(max-width: 38rem) 43vw, (max-width: 64rem) 29vw, (max-width: 119rem) 17vw, 20rem"
                             width="720" height="900" alt="{{ $product['alt'] }}"
                             @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif decoding="async">
                        <span>{{ $product['title'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
        <p>Building a brand? Explore <a href="{{ route('custom-services') }}#labels" wire:navigate>private labels and tags</a>
            or <a href="{{ route('custom-services') }}#sewing" wire:navigate>custom cut and sew</a> for your collection.</p>
    </section>

    <x-home.markets />
    <x-home.design-gallery />
    <x-products.quote />
</x-content-page>
