@props(['design', 'slug', 'title', 'popup' => false])
@php($heading = $popup ? 'h2' : 'h1')

<article class="design-viewer" x-data="productViewer(@js($design))">
    <div class="viewer-header">
        <div>
            <p class="services-kicker">{{ $title }}</p>
            <{{ $heading }} class="viewer-title">{{ $design['name'] }}</{{ $heading }}>
        </div>
        @if ($popup)
            <button type="button" class="viewer-close" aria-label="Close preview" @click="$el.closest('dialog').close()" autofocus>
                <svg class="icon" aria-hidden="true"><use href="#close"/></svg>
            </button>
        @else
            <a class="viewer-close" href="{{ route('products.show', $slug) }}#designs" aria-label="Back to {{ $title }}" wire:navigate>
                <svg class="icon" aria-hidden="true"><use href="#close"/></svg>
            </a>
        @endif
    </div>

    <div class="viewer-studio {{ isset($design['fit']) ? 'viewer-kit' : 'viewer-sample' }}" style="--studio-light: {{ $design['light'] ?? '#ffffff' }}">
        <div class="viewer-stage" x-ref="stage" tabindex="0" role="group" aria-label="Product image. Use left and right to turn, plus and minus to zoom."
             :class="{ magnified: zoom > 1 }"
             @pointerdown="press($event)" @pointermove="drag($event)" @pointerup="release($event)" @pointercancel="cancelDrag()"
             @keydown="key($event)">
            <div class="viewer-canvas" x-ref="canvas">
                <div class="viewer-art" x-ref="art" role="img" aria-label="{{ $design['desc'] }}"
                     :aria-label="name + ', ' + angle + ' view'">
                    @if (isset($design['fit']))
                        <x-hero.kit :kit="$design" />
                    @else
                        <img width="720" height="900" alt="{{ $design['desc'] }}" src="{{ $design['views']['front'] }}"
                             @unless ($popup) fetchpriority="high" @endunless draggable="false" :src="photo">
                    @endif
                </div>
                <template x-for="(point, i) in points" :key="angle + i">
                    <button type="button" class="viewer-spot" :class="{ 'spot-left': point.left < 50 }"
                            :style="{ left: point.left + '%', top: point.top + '%' }" x-show="zoom === 1"
                            @pointerdown.stop @click="inspect(point)" :aria-label="'Zoom in on ' + point.title + '. ' + point.line">
                        <span aria-hidden="true">+</span><span class="spot-caption" x-text="point.title"></span>
                    </button>
                </template>
            </div>
            <span class="studio-note" x-cloak x-show="illustrated">Illustrative view</span>
        </div>
        <div class="viewer-tools" x-cloak>
            <div class="viewer-angles" role="group" aria-label="Viewing angle">
                @foreach (['front', 'side', 'back'] as $view)
                    @if (isset($design['views'][$view]))
                        <button type="button" @click="turn('{{ $view }}')" :aria-pressed="angle === '{{ $view }}'">{{ ucfirst($view) }}</button>
                    @endif
                @endforeach
            </div>
            <div class="viewer-zoom" role="group" aria-label="Zoom controls">
                <button type="button" aria-label="Zoom out" @click="scale(zoom - 0.5)" :disabled="zoom === 1">−</button>
                <button type="button" aria-label="Reset zoom" @click="reset()" x-text="Math.round(zoom * 100) + '%'">100%</button>
                <button type="button" aria-label="Zoom in" @click="scale(zoom + 0.5)" :disabled="zoom === 4">+</button>
            </div>
        </div>
    </div>

    <div class="viewer-description">
        <div class="viewer-features" x-cloak>
            <template x-for="point in points" :key="angle + point.title">
                <button type="button" @click="inspect(point)" :aria-pressed="active === point.title">
                    <strong x-text="point.title"></strong><span x-text="point.line"></span>
                </button>
            </template>
        </div>
        <div class="sr-only" aria-live="polite" x-text="angle + ' view, ' + Math.round(zoom * 100) + '% ' + active"></div>
        <p>{{ $design['desc'] }}</p>
        <p>{{ $design['customize'] }}</p>
        <div class="design-inquiry">
            <a class="service-button" href="#request-quote" @click="requestQuote($dispatch)">
                Get a Quote <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg>
            </a>
            @if ($popup)
                <a href="{{ route('products.design', [$slug, $design['slug']]) }}" wire:navigate>
                    View full page <svg class="icon" aria-hidden="true"><use href="#diagonal"/></svg>
                </a>
            @endif
        </div>
    </div>
</article>
