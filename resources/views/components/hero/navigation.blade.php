@props(['kits'])
@php($onHome = request()->routeIs('home'))

<header class="relative">
  <div class="topbar flex h-full items-center justify-between">
    <a class="wordmark" href="{{ url('/') }}#home" wire:navigate aria-label="Zafoo Sports home" data-action="home">
      <img src="{{ asset('hero/images/favicon.svg') }}" alt="" width="64" height="56">
      <span class="brand"><strong>ZAFOO</strong><small>SPORTS</small></span>
    </a>
    <nav class="primary" :class="{ open: mobileOpen }" id="navigation" aria-label="Main navigation">
      <a href="{{ route('home') }}#home" wire:navigate class="nav-home" data-action="home" @if($onHome) aria-current="page" @endif>Home</a>
      <a href="{{ route('custom-services') }}" wire:navigate.hover @if(request()->routeIs('custom-services')) aria-current="page" @endif>Custom Services</a>
      <div class="category-menu">
        <a href="{{ route('products.index') }}" wire:navigate.hover @if(request()->routeIs('products.*')) aria-current="page" @endif>Products</a>
        <button type="button" id="catalogTrigger" x-ref="catalogTrigger" aria-label="Browse team kits"
                @click="toggleCatalog()" :aria-expanded="String(catalogOpen)" aria-expanded="false" aria-controls="catalog">
          <svg class="icon" aria-hidden="true"><use href="#down"/></svg>
        </button>
        <div id="catalog" hidden :hidden="!catalogOpen">
          @foreach ($kits as $kit)
            @if ($onHome)
              <button type="button" data-product="{{ $loop->index }}">
                <x-hero.kit :kit="$kit" />{{ $kit['name'] }}
              </button>
            @else
              <a href="{{ route('home') }}#kit-{{ $kit['fit'] }}" wire:navigate>
                <x-hero.kit :kit="$kit" />{{ $kit['name'] }}
              </a>
            @endif
          @endforeach
        </div>
      </div>
      @if ($onHome)
        <button data-action="reel">Our Work</button>
        <button data-action="about">About Us</button>
      @else
        <a href="{{ route('home') }}#portfolio" wire:navigate>Our Work</a>
        <a href="{{ route('home') }}#why-zafoo" wire:navigate>About Us</a>
      @endif
    </nav>
    <div class="header-actions">
      @if ($onHome)
        <button class="cta quote-btn" data-action="quote"><span>Request a Quote <svg class="icon"><use href="#diagonal"/></svg></span></button>
      @elseif (request()->routeIs('custom-services', 'products.*'))
        <a class="cta quote-btn" href="#request-quote" @click="mobileOpen = catalogOpen = false"><span>Request a Quote <svg class="icon"><use href="#diagonal"/></svg></span></a>
      @else
        <a class="cta quote-btn" href="{{ route('home') }}#request-quote" wire:navigate><span>Request a Quote <svg class="icon"><use href="#diagonal"/></svg></span></a>
      @endif
      <button class="menu-toggle" x-ref="menuToggle" @click="toggleMenu()" :aria-label="mobileOpen ? 'Close menu' : 'Open menu'" aria-label="Open menu" :aria-expanded="String(mobileOpen)" aria-expanded="false" aria-controls="navigation"><svg class="icon"><use href="#menu" :href="mobileOpen ? '#close' : '#menu'"/></svg></button>
    </div>
  </div>
</header>
