<section class="home-band facility" id="facility" aria-labelledby="facility-title">
  <div class="home-inner home-split">
    <div class="facility-copy">
      <p class="home-kicker">Sialkot, Pakistan</p>
      <h2 class="home-title" id="facility-title">Our Manufacturing <span>Facility</span></h2>
      <fieldset class="workstations">
        <legend class="sr-only">Select a manufacturing stage to see its photo</legend>
        @foreach ([
          'Cutting' => 'We cut the fabric into panels using the measurements for each size.',
          'Stitching' => 'We join the panels and finish the collars, cuffs and waistbands.',
          'Quality Check' => 'We check the finished pieces against your size list and artwork.',
        ] as $stage => $detail)
          <label>
            <input class="sr-only" type="radio" name="workstation" value="{{ $loop->index }}" @checked($loop->first)>
            <span aria-hidden="true">0{{ $loop->iteration }}</span>
            <strong>{{ $stage }}</strong>
            <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg>
            <span class="station-detail">{{ $detail }}</span>
          </label>
        @endforeach
      </fieldset>
      <button class="cta home-cta" type="button" data-action="visit" aria-haspopup="dialog">
        <span>Plan a Factory Visit <svg class="icon" aria-hidden="true"><use href="#diagonal"/></svg></span>
      </button>
    </div>
    <div class="workstation-images" x-intersect.once.margin.300px="$el.classList.add('in-range')">
      <div class="process-photo" role="img" aria-label="Tailor’s shears cutting black sports fabric"></div>
      <div class="process-photo" role="img" aria-label="Machine stitching a bright seam on mesh fabric"></div>
      <div class="process-photo" role="img" aria-label="Measuring the finished garment with a tailor’s tape"></div>
    </div>
  </div>
</section>
