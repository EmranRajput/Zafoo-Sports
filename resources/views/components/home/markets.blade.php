<section class="markets" id="markets" aria-labelledby="markets-title">
  <div class="portfolio-inner">
    <h2 id="markets-title">We make clothing for brands in</h2>
    <ul role="list">
      @foreach (['us' => 'USA', 'gb' => 'United Kingdom', 'au' => 'Australia', 'eu' => 'Europe'] as $flag => $market)
        <li>
          <img src="{{ asset('media/flags/'.$flag.'.svg') }}" width="30" height="20" alt="" loading="lazy">
          {{ $market }}
        </li>
      @endforeach
    </ul>
  </div>
</section>
