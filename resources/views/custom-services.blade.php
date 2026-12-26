<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <title>Custom Services | Zafoo Sports</title>
    <meta name="robots" content="noindex,follow">
    <link rel="canonical" href="{{ route('custom-services') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('hero/images/favicon.svg') }}">
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="zafoo-hero mx-auto max-w-[128rem] @container" x-data="siteNavigation"
         @click.outside="mobileOpen = catalogOpen = false"
         @keydown.escape="if (mobileOpen || catalogOpen) {
             (mobileOpen ? $refs.menuToggle : $refs.catalogTrigger).focus()
             mobileOpen = catalogOpen = false
         }">
        <x-hero.symbols />
        <x-hero.navigation :kits="config('teamwear')" />
    </div>
    <main></main>
    @livewireScripts
</body>
</html>
