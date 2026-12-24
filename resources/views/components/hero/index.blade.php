@php($kits = config('teamwear'))

<div class="zafoo-hero" x-data="teamwearHero(@js($kits))">
  <x-hero.symbols />
  <main class="showcase relative isolate grid overflow-hidden" id="home">
    <x-hero.navigation :kits="$kits" />
    <div class="mainstage relative" style="--kit-light: {{ $kits[0]['light'] }}">
      <div class="copy">
        <p class="eyebrow"><i class="slashes"></i>Sialkot, Pakistan</p>
        <h1><span>Custom Sportswear</span> <span>Manufacturer</span></h1>
        <p class="intro">We make American football jerseys and pants in your <br>team colors, with your logo and player numbers.</p>
        <ol class="production grid grid-cols-3" aria-label="How we make your kit">
          @foreach (['Cutting', 'Stitching', 'Quality Check'] as $step)
            <li class="process-photo"><span>{{ $step }}</span></li>
          @endforeach
        </ol>
        <div class="main-actions">
          <button class="cta bulk-quote" data-action="quote"><span>Get a Bulk Quote <svg class="icon"><use href="#diagonal"/></svg></span></button>
          <button class="cta sub-action watch" data-action="process"><i class="circle"><svg class="icon"><use href="#play"/></svg></i>See How It's Made</button>
        </div>
      </div>
      <div class="product-area">
        <div class="display-rig">
          <div class="product-stage" role="group" aria-label="{{ $kits[0]['name'] }}. {{ $kits[0]['desc'] }}">
            <span class="tilt"><span id="product"><x-hero.kit :kit="$kits[0]" featured /></span></span>
          </div>
          <div id="kitDetails" role="group" aria-label="Explore kit details"></div>
        </div>
        <div class="viewer-actions flex items-center">
          <button class="circle prev" data-step="-1" aria-label="Previous kit"><svg class="icon"><use href="#arrow"/></svg></button>
          <button class="turn-kit" type="button" id="turnKit">
            <svg class="icon" aria-hidden="true"><use href="#turn"/></svg><span>View back</span>
          </button>
          <button class="cycle circle" id="cycle" type="button" aria-label="Pause slideshow">
            <svg class="icon" aria-hidden="true"><use href="#pause"/></svg>
          </button>
          <button class="circle next" data-step="1" aria-label="Next kit"><svg class="icon"><use href="#arrow"/></svg></button>
        </div>
      </div>
      <x-hero.controls :kits="$kits" />
    </div>
  </main>
  <dialog id="panel" aria-labelledby="panel-title">
    <button class="circle close" type="button" aria-label="Close dialog" autofocus><svg class="icon"><use href="#close"/></svg></button>
    <div id="panelBody"></div>
  </dialog>
  <noscript>Enable JavaScript to switch kits and explore product details.</noscript>
</div>
