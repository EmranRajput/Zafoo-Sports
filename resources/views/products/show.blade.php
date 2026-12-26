@php
    $title = $product['title'];
    $image = asset($design['image'] ?? 'media/products/'.$slug.'.webp');
    $description = $design['desc'] ?? $product['description'];
    $pageTitle = $design['name'] ?? 'Custom '.$product['heading'].' Manufacturer';
    $number = \App\Support\WhatsApp::number();
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Product',
                'name' => $design['name'] ?? 'Custom '.$title,
                'description' => $description,
                'image' => $image,
                'url' => url()->current(),
                'brand' => ['@type' => 'Brand', 'name' => 'Zafoo Sports'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => route('products.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $title, 'item' => route('products.show', $slug)],
                ],
            ],
        ],
    ];
    if (isset($design)) {
        $schema['@graph'][1]['itemListElement'][] = [
            '@type' => 'ListItem', 'position' => 4, 'name' => $design['name'], 'item' => url()->current(),
        ];
    }
@endphp

<x-content-page :title="$pageTitle" :description="$description" :image="$image" :image-alt="$design['desc'] ?? $product['alt']">
    <x-slot:head>
        @if (isset($design['fit']))
            @php
                // Only preload the visible angle on a direct design visit.
                $sheets = array_map(
                    static fn ($part) => $part['image']['file'] ?? ($part['sheet'] === 'venom' ? 'venom-display.webp' : $part['sheet'].'.webp'),
                    $design['views']['front']
                );
            @endphp
            @foreach (array_unique($sheets) as $sheet)
                <link rel="preload" as="image" href="{{ Vite::asset('resources/hero/images/'.$sheet) }}" fetchpriority="high">
            @endforeach
        @endif
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    </x-slot:head>
    @isset($design)
        <section class="design-page" id="home">
            <nav class="product-trail" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" wire:navigate>Home</a>
                <span aria-hidden="true">›</span>
                <a href="{{ route('products.index') }}" wire:navigate>Products</a>
                <span aria-hidden="true">›</span>
                <a href="{{ route('products.show', $slug) }}#designs" wire:navigate>{{ $title }}</a>
                <span aria-hidden="true">›</span>
                <span aria-current="page">{{ $design['name'] }}</span>
            </nav>
            <x-products.viewer :design="$design" :title="$title" :slug="$slug" />
        </section>
    @else
    <section class="services-intro product-intro" id="home" aria-labelledby="product-title">
        <nav class="product-trail" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" wire:navigate>Home</a>
            <span aria-hidden="true">›</span>
            <a href="{{ route('products.index') }}" wire:navigate>Products</a>
            <span aria-hidden="true">›</span>
            <span aria-current="page">{{ $title }}</span>
        </nav>
        <p class="services-kicker">Custom {{ $title }}</p>
        <h1 id="product-title">Custom <br><mark>{{ $product['heading'] }}</mark> <br>Manufacturer</h1>
        <p class="services-summary">{{ $product['description'] }}</p>
        <ul class="product-facts" role="list">
            <li>50 pieces per style</li>
            <li>Mix sizes</li>
            <li>Sample before production</li>
            <li>Private labels</li>
            <li>Made in Sialkot, Pakistan</li>
        </ul>
        <div class="product-actions">
            <a href="#designs" class="service-button browse-designs">View designs <svg class="icon" aria-hidden="true"><use href="#down"/></svg></a>
            <a class="service-button quote-request" href="#request-quote">Get a Quote <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg></a>
            @if ($number)
                <a class="service-button call-request" target="_blank" rel="noopener noreferrer"
                   href="https://wa.me/{{ $number }}?text={{ rawurlencode('Hi Zafoo Sports, could we arrange a call about custom '.$title.'?') }}">Request a Call on WhatsApp</a>
            @endif
        </div>
    </section>
    <x-products.collection :slug="$slug" :title="$title" :designs="$designs" />
    @if ($slug === 'football-uniforms')
        <x-home.design-gallery />
    @endif
    @endisset
    <section class="product-details" aria-labelledby="details-title">
        <div>
            <h2 id="details-title">Customize your {{ $title === 'T-Shirts' ? 'T-shirts' : strtolower($title) }}</h2>
            <dl>
                <dt>Style and fit</dt>
                <dd>{{ $product['style'] }}</dd>
                <dt>Fabric options</dt>
                <dd>{{ $product['fabric'] }}</dd>
                <dt>Branding and artwork</dt>
                <dd>{{ $product['branding'] }}</dd>
                <dt>Order size and timing</dt>
                <dd>Start with 50 pieces per design, with mixed sizes. Share your quantity, sample requirements and destination so we can estimate production and shipping times separately.</dd>
            </dl>
            @isset($design)
                <div class="product-links">
                    <a href="{{ route('products.show', $slug) }}#designs" wire:navigate>Back to {{ $title }}</a>
                    @if ($slug === 'football-uniforms')
                        <a href="{{ route('products.show', $slug) }}#design-gallery" wire:navigate>See our youth football gallery</a>
                    @endif
                </div>
            @else
                <a href="{{ route('products.index') }}" wire:navigate>Browse all products</a>
            @endisset
        </div>
    </section>
    <x-products.quote :selection="$title" :design="$design['name'] ?? ''" />
</x-content-page>
