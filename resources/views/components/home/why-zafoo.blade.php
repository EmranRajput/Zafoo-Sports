<section class="home-band home-light why-zafoo" id="why-zafoo" aria-labelledby="why-title">
  <div class="home-inner">
    <div class="why-intro">
      <h2 id="why-title">Why Brands Choose Us</h2>
      <p>
        <strong>Zafoo Sports</strong> makes <mark>custom teamwear</mark> in Sialkot, Pakistan.
        <br>We match <mark>your colors and logo</mark> across the kit, with <mark>sizes and numbers</mark> for each player.
      </p>
    </div>

    <div class="why-panel">
      <div class="team-film" x-data="{ started: false }"
           x-intersect:leave="if (started) $refs.film.pause()"
           x-on:visibilitychange.document="if (document.hidden && started) $refs.film.pause()"
           x-on:livewire:navigating.document="if (started) $refs.film.pause()">
        <video x-ref="film" src="{{ asset('media/zafoo-teamwear.mp4') }}"
               width="800" height="600" controls playsinline preload="none"
               aria-label="Zafoo Sports production reel" aria-describedby="film-description"
               x-bind:controls="started" x-on:play="started = true"
               x-on:ended="started = false; if (document.activeElement === $el) $nextTick(() => $refs.cover.focus({preventScroll: true}))">
          <a href="{{ asset('media/zafoo-teamwear.mp4') }}">Watch the Zafoo Sports production reel</a>
        </video>
        <p class="sr-only" id="film-description">
          This silent reel shows the JR Cubs football kit, followed by fabric cutting, machine stitching,
          a measurement check and a selection of Zafoo Sports uniforms.
        </p>
        <button class="film-cover" type="button" aria-label="Play the Zafoo Sports production reel"
                x-ref="cover" x-cloak x-show="!started"
                x-on:click="started = true; $refs.film.play().catch(() => { started = false }); $nextTick(() => $refs.film.focus({preventScroll: true}))">
          <img src="{{ asset('media/zafoo-teamwear-poster.webp') }}" alt="" width="800" height="600"
               loading="lazy" decoding="async">
          <span class="film-play"><svg class="icon" aria-hidden="true"><use href="#play"/></svg></span>
        </button>
      </div>

      <div class="why-overview">
        <h3 class="why-tag">Wholesale &amp; Custom</h3>
        <p class="why-summary">
          <strong>Zafoo Sports</strong> makes American football jerseys and padded pants, basketball uniforms,
          hoodies, joggers and varsity jackets. Our minimum is 50 pieces per style or design.
          You can mix sizes in one order and add each player’s number. Send us your artwork and roster
          so we can confirm the fit and logo placement with you.
        </p>

        <ul class="production-gallery" aria-label="Illustrations of manufacturing and shipping" role="list">
          @foreach (['Stitching', 'Cut & Sew', 'Embroidery', 'Packing', 'Dispatch', 'Sea Freight'] as $caption)
            <li>
              <img src="{{ asset('media/production-gallery.webp') }}" width="1983" height="793" alt=""
                   loading="lazy" decoding="async">
              <span>{{ $caption }}</span>
            </li>
          @endforeach
        </ul>

        <div class="why-outro">
          <h3><strong>From sample</strong> to shipment.</h3>
          <p>Once you approve the sample, we make your kits and check the measurements, stitching and player numbers before packing.</p>
        </div>

        <div class="why-actions">
          <ol class="kit-milestones" aria-label="Order stages" role="list">
            <li>
              <span><svg class="icon" aria-hidden="true" viewBox="0 0 24 24">
                <path d="M8 3a4 4 0 0 0 8 0l6 3-2.5 5-2.5-1v11H7V10l-2.5 1L2 6Z"/>
              </svg></span>
              Sample
            </li>
            <li>
              <span><svg class="icon" aria-hidden="true" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>
              </svg></span>
              Approval
            </li>
            <li>
              <span><svg class="icon" aria-hidden="true" viewBox="0 0 24 24">
                <circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/>
                <path d="M8 8l12 12M8 16 20 4"/>
              </svg></span>
              Production
            </li>
            <li>
              <span><svg class="icon" aria-hidden="true" viewBox="0 0 24 24">
                <path d="M12 2 3.5 6v6c0 5 4 8 8.5 10 4.5-2 8.5-5 8.5-10V6ZM8.5 12l2.5 2.5 5-5"/>
              </svg></span>
              Quality Check
            </li>
            <li>
              <span><svg class="icon" aria-hidden="true" viewBox="0 0 24 24">
                <path d="M12 2v3M6 11V5h12v6M5 17l-3-5 10-3 10 3-3 5M12 9v6M2 20q2.5 2 5 0t5 0 5 0 5 0"/>
              </svg></span>
              Shipping
            </li>
          </ol>
          <a class="cta home-cta" href="#request-quote">
            <span>Get a Quote <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg></span>
          </a>
        </div>
      </div>
    </div>

    <dl class="why-facts" aria-label="Team order highlights">
      <div>
        <dt>50 PCS</dt>
        <dd>Minimum per style or design</dd>
      </div>
      <div>
        <dt>15 Years</dt>
        <dd>Making custom sportswear</dd>
      </div>
      <div>
        <dt>3-Step</dt>
        <dd>Quality check before shipping</dd>
      </div>
      <div>
        <dt>24/7</dt>
        <dd>Customer support</dd>
      </div>
    </dl>
  </div>
</section>
