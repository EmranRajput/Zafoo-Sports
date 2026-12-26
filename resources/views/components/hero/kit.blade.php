@props(['kit', 'featured' => false])

<span class="kit" data-fit="{{ $kit['fit'] }}" data-view="front" @unless($featured) aria-hidden="true" @endunless>
    @foreach ($kit['views']['front'] as $part)
        <span class="part {{ $loop->first ? 'upper' : 'lower' }}" data-view="front" data-sheet="{{ $part['sheet'] }}" style="{{ $part['style'] }}">
            <span class="travel"><span class="drift">
                @if ($featured && isset($part['image']))
                    <span class="fabric" style="background-image:none">
                        <img src="{{ Vite::asset('resources/hero/images/'.$part['image']['file']) }}"
                             alt="{{ $part['image']['alt'] }}" width="{{ $part['image']['width'] }}"
                             height="{{ $part['image']['height'] }}" style="{{ $part['image']['style'] }}"
                             fetchpriority="high" draggable="false">
                    </span>
                @else
                    <span class="fabric"></span>
                @endif
            </span></span>
        </span>
    @endforeach
</span>
