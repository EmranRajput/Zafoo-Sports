@php
  $onHome = request()->routeIs('home');
  $home = $onHome ? '' : route('home');
@endphp
<x-home.social />
<footer class="site-footer">
  <div class="home-inner">
    <div class="footer-main">
      <div class="footer-brand">
        <a class="wordmark" href="{{ $home }}#home" @unless($onHome) wire:navigate @endunless aria-label="Zafoo Sports home">
          <img src="{{ asset('hero/images/favicon.svg') }}" alt="" width="64" height="56">
          <span class="brand"><strong>ZAFOO</strong><small>SPORTS</small></span>
        </a>
        <p>Custom team uniforms and warmups<br>made in Sialkot, Pakistan.</p>
      </div>
      <nav aria-label="Teamwear">
        <h2>Teamwear</h2>
        @foreach (['Football Uniforms', 'Basketball Uniforms', 'Hoodies & Joggers', 'Varsity Jackets'] as $category)
          @if ($onHome)
            <button type="button" data-product="{{ $loop->index }}" aria-controls="product">{{ $category }}</button>
          @else
            <a href="{{ $home }}#kit-{{ config('teamwear')[$loop->index]['fit'] }}" wire:navigate>{{ $category }}</a>
          @endif
        @endforeach
      </nav>
      <nav aria-label="Zafoo Sports">
        <h2>Zafoo Sports</h2>
        <a href="{{ route('products.index') }}" wire:navigate>All Products</a>
        <a href="{{ $home }}#portfolio" @unless($onHome) wire:navigate @endunless>Our Portfolio</a>
        <a href="{{ $home }}#why-zafoo" @unless($onHome) wire:navigate @endunless>Why Choose Us</a>
        <a href="{{ $home }}#facility" @unless($onHome) wire:navigate @endunless>Manufacturing Facility</a>
      </nav>
      <nav aria-label="Ordering">
        <h2>Orders</h2>
        <a href="{{ $home }}#how-it-works" @unless($onHome) wire:navigate @endunless>How It Works</a>
        <a href="{{ $home }}#faq" @unless($onHome) wire:navigate @endunless>FAQs</a>
        <a href="#request-quote">Request a Quote <svg class="icon" aria-hidden="true"><use href="#diagonal"/></svg></a>
      </nav>
    </div>
    <div class="footer-end">
      <small>&copy; {{ now()->year }} Zafoo Sports. All rights reserved.</small>
      <a href="{{ $onHome ? '#home' : '#page-top' }}">Back to top <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg></a>
    </div>
  </div>
</footer>
