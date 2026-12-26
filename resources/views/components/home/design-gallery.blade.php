@php
    $rows = [
        [
            ['Team Colors', 'Mesh jerseys in red, yellow, green, blue and black'],
            ['Player Numbers', 'Red number 24 with white stitching on black mesh'],
            ['Collar Styles', 'Black V-neck with lime and white stripes'],
            ['Team Crests', 'Embroidered black and lime bird crest on a white jersey'],
            ['Matching Sets', 'Orange basketball jersey with matching navy shorts'],
            ['Jersey Patterns', 'Diagonal blue brush strokes across a jersey sleeve'],
        ],
        [
            ['Varsity Patches', 'Cream chenille letter A on a green varsity jacket'],
            ['Player Names', 'Parker and number 07 on the back of a navy jersey'],
            ['Hood Lining', 'Grey hoodie with patterned lining and lime drawcord tips'],
            ['Embroidery', 'Machine stitching a lime lightning bolt on black fabric'],
            ['Side Stripes', 'Cream and gold trim on burgundy basketball shorts'],
            ['Color Blocking', 'Navy, white and red panels on a zip-up jacket'],
        ],
    ];
@endphp

<section id="design-gallery" class="design-gallery home-light" aria-labelledby="design-title"
         x-data="designGallery" x-intersect:enter="visible = true" x-intersect:leave="visible = false">
    <div class="design-intro">
        <p class="design-kicker">Design Gallery</p>
        <h2 id="design-title">Make It <mark>Yours</mark></h2>
        <p class="design-summary">Explore sample designs for team uniforms, warmups and varsity jackets.</p>
    </div>

    <div class="design-rows" :class="{ ready: true, looping: loop, playing: visible && !paused }"
         :style="{ '--page': page }"
         @touchstart.passive="startSwipe($event)" @touchend.passive="endSwipe($event)">
        @foreach ($rows as $rowIndex => $row)
            <div class="design-row">
                <div class="design-strip">
                    @foreach (array_chunk($row, 2) as $pair)
                        <div class="design-pair">
                            @foreach ($pair as $column => [$label, $alt])
                                @php
                                    $wide = $column === $rowIndex;
                                    $base = asset('media/design-gallery/'.Str::slug($label));
                                    [$width, $height] = $wide ? [636, 398] : [504, 504];
                                @endphp
                                <figure>
                                    <img src="{{ $base }}.webp" alt="{{ $alt }}"
                                         srcset="{{ $base }}-sm.webp {{ $width / 2 }}w, {{ $base }}.webp {{ $width }}w"
                                         sizes="auto, (max-width: 70rem) {{ $wide ? '53vw' : '39vw' }}, {{ $wide ? '18vw' : '12vw' }}"
                                         width="{{ $width }}" height="{{ $height }}" loading="lazy" decoding="async">
                                    <figcaption>{{ $label }}</figcaption>
                                </figure>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="design-controls" x-cloak>
        <button type="button" class="design-back" aria-label="Previous designs" @click="move(-1)">
            <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg>
        </button>
        <div class="design-progress" aria-hidden="true"><span :style="{ transform: 'translateX(' + page * 100 + '%)' }"></span></div>
        <button type="button" class="design-next" aria-label="Next designs" @click="move(1)">
            <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg>
        </button>
        <button type="button" class="design-play" @click="paused = !paused"
                :aria-label="paused ? 'Play design gallery' : 'Pause design gallery'">
            <svg class="icon" aria-hidden="true"><use :href="paused ? '#play' : '#pause'"/></svg>
        </button>
    </div>
</section>
