@props(['kits'])

<section class="portfolio" id="portfolio" aria-labelledby="portfolio-title">
  <div class="portfolio-inner">
    <div class="portfolio-heading">
      <h2 id="portfolio-title">Our Portfolio</h2>
      <p>Premium sportswear products manufactured for international brands.</p>
      <button type="button" class="cta portfolio-reel" data-action="reel" aria-haspopup="dialog">
        <svg class="icon" aria-hidden="true"><use href="#play"/></svg> Watch Reel
      </button>
    </div>

    <ul class="portfolio-grid" role="list" x-intersect.once.margin.160px="$el.classList.add('in-range')">
      @foreach ($kits as $kit)
        <li>
          <button type="button" class="portfolio-kit" id="kit-{{ $kit['fit'] }}" data-product="{{ $loop->index }}"
                  aria-label="View {{ $kit['name'] }} in the kit viewer" aria-controls="product"
                  style="--kit-light: {{ $kit['light'] }}">
            <x-hero.kit :kit="$kit" />
            <span class="portfolio-caption">
              <strong>{{ $kit['team'] }}</strong>
              <span>{{ Str::after($kit['name'], $kit['team'].' ') }}</span>
            </span>
            <span class="portfolio-arrow" aria-hidden="true">
              <svg class="icon"><use href="#diagonal"/></svg>
            </span>
          </button>
        </li>
      @endforeach
    </ul>
  </div>
</section>
