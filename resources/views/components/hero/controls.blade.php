@props(['kits'])

<div class="shelf" role="region" aria-label="Featured teamwear" aria-roledescription="carousel">
  <div id="thumbnails" role="group" aria-label="Choose a kit">
    @foreach ($kits as $kit)
      <button class="sample" type="button" data-product="{{ $loop->index }}" aria-label="Show {{ $kit['name'] }}"
              title="{{ $kit['name'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
        <x-hero.kit :kit="$kit" />
        <svg class="progress" viewBox="0 0 100 100" aria-hidden="true">
          <circle cx="50" cy="50" r="48" pathLength="100"/>
        </svg>
        <span class="category">{{ $kit['category'] }}</span>
      </button>
    @endforeach
  </div>
  <div id="announcement" class="sr-only" role="status" aria-atomic="true"></div>
</div>
