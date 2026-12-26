@php($kits = config('teamwear'))
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <title>Custom Sportswear Manufacturer in Sialkot | Zafoo Sports</title>
    <meta name="description" content="Explore custom American football kits, basketball uniforms and teamwear made in Sialkot, Pakistan. View complete kits from multiple angles and inspect their fabric, stitching and graphics.">
    <meta name="theme-color" content="#000000">
    <link rel="canonical" href="{{ route('home') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('hero/images/favicon.svg') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('home') }}">
    <meta property="og:title" content="Custom Sportswear Manufacturer in Sialkot | Zafoo Sports">
    <meta property="og:description" content="Explore custom American football kits, basketball uniforms and teamwear made in Sialkot, Pakistan. View complete kits from multiple angles and inspect their fabric, stitching and graphics.">
    <meta property="og:image" content="{{ Vite::asset('resources/hero/images/football.webp') }}">
    <meta property="og:image:alt" content="Black JR Cubs number 24 football jersey with red lettering and striped sleeves">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preload" as="font" type="font/woff2" href="{{ Vite::asset('resources/hero/fonts/barlow-condensed-extrabold.woff2') }}" crossorigin>
    @foreach ($kits[0]['views']['front'] as $part)
        <link rel="preload" as="image" href="{{ Vite::asset('resources/hero/images/'.$part['image']['file']) }}" fetchpriority="high">
    @endforeach
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#000000]">
    <div class="zafoo-hero" x-data="teamwearHero(@js($kits))">
        <x-hero.symbols />
        <main>
            <x-hero :kits="$kits" />
            <x-manufacturing />
            <x-home.markets />
            <x-portfolio :kits="$kits" />
            <x-home.design-gallery />
            <x-home.why-zafoo />
            <x-home.apparel-manufacturers />
            <x-home.facility />
            <x-home.why-us />
            <x-home.how-it-works />
            <x-home.faq />
            <x-home.request-quote />
        </main>
        <x-home.footer />
        <x-floating-whatsapp />
        <dialog id="panel" aria-labelledby="panel-title">
            <button class="circle close" type="button" aria-label="Close dialog" autofocus><svg class="icon"><use href="#close"/></svg></button>
            <div id="panelBody"></div>
        </dialog>
        <noscript>Enable JavaScript to switch kits and explore product details.</noscript>
    </div>
    @livewireScriptConfig
</body>
</html>
