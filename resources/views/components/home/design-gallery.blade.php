@php
    $rows = [
        [
            ['jr-cubs', 'JR Cubs', 'Three JR Cubs players in red jerseys and matching pants on a locker room bench', 562, 744],
            ['team-lineup', 'Team Lineup', 'Four teammates in black uniforms with red numbers and silver helmets posing on grass', 350, 462],
            ['gators', 'Gators in Motion', 'Gators player in a white jersey and orange socks turning toward the ball carrier', 744, 758],
            ['village-boys', 'Village Boys 6U', 'Young player in a black helmet, white uniform with orange stripes and pink socks', 414, 764],
            ['water-break', 'Water Break', 'Player in a black jersey and white gloves drinking water on the sideline', 570, 750],
            ['purple-and-white', 'Purple & White', 'Two helmeted players showing purple and white uniforms with contrasting numbers', 524, 752],
        ],
        [
            ['number-seven', 'Number 7', 'Red number 7 outlined in white on the back of a black football jersey', 566, 755],
            ['pregame-huddle', 'Before Kickoff', 'Village Boys players in white uniforms gathered with their coach under the goalpost', 347, 472],
            ['the-ville', 'The Ville', 'Player wearing a black number 12 jersey with gold and white shoulder stripes', 749, 748],
            ['sideline', 'On the Sideline', 'Coach next to players in red uniforms with white numbers and striped black helmets', 761, 517],
            ['tc-ducks', 'TC Ducks', 'TC Ducks players in green jerseys and orange helmets posing with their coaches on the field', 754, 500],
        ],
    ];
@endphp

<section id="design-gallery" class="design-gallery home-light" aria-labelledby="design-title"
         x-data="designGallery" x-intersect:enter="visible = true" x-intersect:leave="visible = false">
    <div class="design-intro">
        <p class="design-kicker">Youth Football Gallery</p>
        <h2 id="design-title">Made by <mark>Zafoo Sports</mark></h2>
        <p class="design-summary">We made these custom football uniforms for the JR Cubs, the TC Ducks and other youth teams, using each team’s colors, logos and player numbers.</p>
    </div>

    <div class="design-rows" :class="{ ready: true, looping: loop, playing: visible && !paused }"
         :style="{ '--page': page }"
         @touchstart.passive="startSwipe($event)" @touchend.passive="endSwipe($event)">
        @foreach ($rows as $row)
            <div class="design-row">
                <div class="design-strip">
                    @foreach (array_chunk($row, 2) as $pair)
                        <div class="design-pair">
                            @foreach ($pair as [$photo, $label, $alt, $width, $height])
                                @php
                                    $base = asset('media/design-gallery/'.$photo);
                                    $sizes = count($pair) === 1 ? '94vw, 32vw' : '47vw, 16vw';
                                @endphp
                                <figure data-photo="{{ $photo }}">
                                    <img src="{{ $base }}.webp" alt="{{ $alt }}"
                                         srcset="{{ $base }}-sm.webp {{ round($width / 2) }}w, {{ $base }}.webp {{ $width }}w"
                                         sizes="auto, (max-width: 50rem) {{ $sizes }}"
                                         width="{{ $width }}" height="{{ $height }}" loading="lazy" fetchpriority="low" decoding="async">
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
        <button type="button" class="design-back" aria-label="Previous team photos" @click="move(-1)">
            <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg>
        </button>
        <div class="design-progress" aria-hidden="true"><span :style="{ transform: 'translateX(' + page * 100 + '%)' }"></span></div>
        <button type="button" class="design-next" aria-label="Next team photos" @click="move(1)">
            <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg>
        </button>
        <button type="button" class="design-play" @click="paused = !paused"
                :aria-label="paused ? 'Play football gallery' : 'Pause football gallery'">
            <svg class="icon" aria-hidden="true"><use :href="paused ? '#play' : '#pause'"/></svg>
        </button>
    </div>
</section>
