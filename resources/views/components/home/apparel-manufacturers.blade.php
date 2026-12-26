<section class="home-band home-light apparel" id="apparel-manufacturers" aria-labelledby="apparel-title">
  <div class="home-inner">
    <div class="apparel-heading">
      <p>Untold Stories</p>
      <h2 id="apparel-title">Apparel Manufacturers</h2>
    </div>

    <div class="apparel-layout">
      <div class="apparel-copy">
        <p>
          <strong>Zafoo Sports</strong> makes custom apparel in Sialkot, Pakistan. You can order as few as
          50 pieces per style or design and mix sizes to fit your team.
        </p>
        <p>
          A team kit often starts with a jersey you already wear. Send us a photo or sketch and tell us
          what you want to keep. You might like the cut of the collar but want a different sleeve length,
          a wider stripe or more room for a sponsor’s logo.
        </p>
        <p>
          <strong>Zafoo Sports</strong> makes American football jerseys and padded pants, basketball jerseys
          and shorts, hoodies, joggers and varsity jackets. We can carry your team colors across the
          collection, from the trim on a game jersey to the embroidered crest on a warmup jacket.
        </p>
        <p>
          Before we cut the full order, you can review a sample. Check the fit, the position of your
          crest and how the lettering looks against the fabric. For a team order, list each player’s
          name, number and sizes together so we can match every top with the right bottoms.
        </p>
        <p>
          Looking for another style? Browse the options below and <a href="#request-quote">request a quote</a>
          with your garment, quantity and delivery date. We’ll confirm what we can make and when it can ship.
        </p>
      </div>

      <div class="apparel-photos">
        <img src="{{ asset('media/apparel-studio.webp') }}"
             srcset="{{ asset('media/apparel-studio-sm.webp') }} 640w, {{ asset('media/apparel-studio.webp') }} 1024w"
             sizes="(max-width: 32.6rem) 92vw, (width < 48rem) 30rem, (max-width: 117rem) 35vw, 40rem"
             width="1024" height="1536" loading="lazy" decoding="async"
             alt="Two designers reviewing a navy basketball jersey, a sewing workshop and a close-up of stitching on mesh">
      </div>

      <ul class="apparel-styles" aria-label="Apparel styles to ask about" role="list">
        @foreach ([
          'Custom Hoodies', 'Shirts', 'T-Shirts', 'Polo Shirts', 'Bomber Jackets', 'Quilted Jackets', 'Underwear',
          'Sports Bra', 'Leggings', 'Tank Tops', 'Crop Tops', 'Crop Hoodies', 'Sweatshirts', 'Shorts',
          'Trousers', 'Joggers', 'Cargo Pants', 'Cargo Shorts', 'Aprons', 'Kitchen Apparel', 'Hospital Uniforms',
        ] as $style)
          <li>{{ $style }}</li>
        @endforeach
      </ul>
    </div>
  </div>
</section>
