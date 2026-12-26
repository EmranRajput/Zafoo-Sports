<footer class="site-footer">
  <div class="home-inner">
    <div class="footer-main">
      <div class="footer-brand">
        <a class="wordmark" href="#home" aria-label="Zafoo Sports home">
          <img src="{{ asset('hero/images/favicon.svg') }}" alt="" width="64" height="56">
          <span class="brand"><strong>ZAFOO</strong><small>SPORTS</small></span>
        </a>
        <p>Custom team uniforms and warmups<br>made in Sialkot, Pakistan.</p>
      </div>
      <nav aria-label="Teamwear">
        <h2>Teamwear</h2>
        @foreach (['Football Uniforms', 'Basketball Uniforms', 'Hoodies & Joggers', 'Varsity Jackets'] as $category)
          <button type="button" data-product="{{ $loop->index }}" aria-controls="product">{{ $category }}</button>
        @endforeach
      </nav>
      <nav aria-label="Zafoo Sports">
        <h2>Zafoo Sports</h2>
        <a href="#portfolio">Our Portfolio</a>
        <a href="#why-zafoo">Why Choose Us</a>
        <a href="#facility">Manufacturing Facility</a>
      </nav>
      <nav aria-label="Ordering">
        <h2>Orders</h2>
        <a href="#how-it-works">How It Works</a>
        <a href="#faq">FAQs</a>
        <a href="#request-quote">Request a Quote <svg class="icon" aria-hidden="true"><use href="#diagonal"/></svg></a>
      </nav>
    </div>
    <div class="footer-end">
      <small>&copy; {{ now()->year }} Zafoo Sports. All rights reserved.</small>
      <a href="#home">Back to top <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg></a>
    </div>
  </div>
</footer>
