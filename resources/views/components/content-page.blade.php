@props(['title', 'description', 'image', 'imageAlt'])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <title>{{ $title }} | Zafoo Sports</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#000000">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('hero/images/favicon.svg') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title }} | Zafoo Sports">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:alt" content="{{ $imageAlt }}">
    <meta name="twitter:card" content="summary_large_image">
    {{ $head ?? '' }}
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="zafoo-hero content-page" id="page-top" x-data="siteNavigation"
         @keydown.escape="if (mobileOpen || catalogOpen) {
             (mobileOpen ? $refs.menuToggle : $refs.catalogTrigger).focus()
             mobileOpen = catalogOpen = false
         }">
        <x-hero.symbols />
        <div class="mx-auto max-w-[128rem] @container" @click.outside="mobileOpen = catalogOpen = false">
            <x-hero.navigation :kits="config('teamwear')" />
        </div>
        <main class="home-light">
            {{ $slot }}
        </main>
        <x-home.footer />
        <x-floating-whatsapp />
    </div>
    @livewireScriptConfig
</body>
</html>
