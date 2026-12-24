@props(['kits'])

<header class="relative">
  <div class="topbar flex h-full items-center justify-between">
    <a class="wordmark" href="{{ url('/') }}#home" wire:navigate aria-label="Zafoo Sports home" data-action="home">
      <img src="{{ asset('hero/images/favicon.svg') }}" alt="" width="64" height="56">
      <span class="brand"><strong>ZAFOO</strong><small>SPORTS</small></span>
    </a>
    <nav class="primary" :class="{ open: mobileOpen }" id="navigation" aria-label="Main navigation">
      <a href="{{ url('/') }}#home" wire:navigate class="nav-home" data-action="home" aria-current="page">Home</a>
      <div class="category-menu">
        <button id="catalogTrigger" @click="toggleCatalog()" :aria-expanded="String(catalogOpen)" aria-expanded="false" aria-controls="catalog">Products <svg class="icon"><use href="#down"/></svg></button>
        <div id="catalog" hidden :hidden="!catalogOpen">
            @foreach ($kits as $kit)
              <button type="button" data-product="{{ $loop->index }}">
                <x-hero.kit :kit="$kit" />{{ $kit['name'] }}
              </button>
            @endforeach
          </div>
      </div>
      <button data-action="reel">Our Work</button>
      <button data-action="about">About Us</button>
    </nav>
    <div class="header-actions">
      <button class="cta quote-btn" data-action="quote"><span>Request a Quote <svg class="icon"><use href="#diagonal"/></svg></span></button>
      <button class="menu-toggle" @click="toggleMenu()" :aria-label="mobileOpen ? 'Close menu' : 'Open menu'" aria-label="Open menu" :aria-expanded="String(mobileOpen)" aria-expanded="false" aria-controls="navigation"><svg class="icon"><use href="#menu" :href="mobileOpen ? '#close' : '#menu'"/></svg></button>
    </div>
  </div>
</header>
