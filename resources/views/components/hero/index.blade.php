@props(['kits'])

<section class="showcase relative isolate grid overflow-hidden" id="home" aria-labelledby="hero-heading">
    <x-hero.navigation :kits="$kits" />
    <div class="mainstage relative" style="--kit-light: {{ $kits[0]['light'] }}">
      <div class="copy">
        <p class="eyebrow"><i class="slashes"></i>Sialkot, Pakistan</p>
        <h1 id="hero-heading"><span>Custom Sportswear</span> <span>Manufacturer</span></h1>
        <p class="intro">We make American football jerseys and pants in your <br>team colors, with your logo and player numbers.</p>
        <ol class="production grid grid-cols-3" aria-label="How we make your kit">
          @foreach (['cutting' => 'Cutting', 'stitching' => 'Stitching', 'quality-check' => 'Quality Check'] as $clip => $step)
            <li class="process-photo">
              <video data-clip="{{ $clip }}" width="288" height="260" muted playsinline preload="none"
                     aria-hidden="true" disablepictureinpicture></video>
              <span>{{ $step }}</span>
            </li>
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
          <div id="kitDetails" role="group" aria-label="Explore kit details" hidden></div>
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
</section>
