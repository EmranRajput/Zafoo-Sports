@props(['slug', 'title', 'designs'])

<section class="product-collection" id="designs" aria-labelledby="collection-title">
    <div class="collection-heading">
        <div>
            <p class="services-kicker">Our Portfolio</p>
            <h2 id="collection-title">{{ $title }}</h2>
        </div>
        <p>Open a design to see every angle and zoom in on the details.</p>
    </div>
    <ul role="list" class="design-cards">
        @foreach ($designs as $item)
            <li class="design-card" x-data="{ viewing: false }">
                <a class="design-page-link" href="{{ route('products.design', [$slug, $item['slug']]) }}" wire:navigate>
                    <span class="design-card-photo">
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['desc'] }}" width="720" height="900"
                             srcset="{{ asset(Str::beforeLast($item['image'], '.webp').'-card.webp') }} 480w, {{ asset($item['image']) }} 720w"
                             sizes="(max-width: 38rem) clamp(185px, 59vw, 250px), clamp(185px, 22vw, 300px)"
                             @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif decoding="async">
                    </span>
                    <span class="design-card-info">
                        <span class="services-kicker">{{ isset($item['fit']) ? 'Team kit' : 'Sample design' }}</span>
                        <strong>{{ $item['name'] }}</strong>
                        @if (count($designs) === 1)
                            <span class="design-card-summary">{{ $item['desc'] }}</span>
                        @endif
                        <span class="design-more">Product details <svg class="icon" aria-hidden="true"><use href="#diagonal"/></svg></span>
                    </span>
                </a>
                <button type="button" class="quick-view" x-cloak aria-haspopup="dialog" aria-label="Quick view of {{ $item['name'] }}"
                        @click="viewing = true; $nextTick(() => { $refs.preview.showModal(); $refs.preview.scrollTop = 0 })">
                    <span><svg class="icon" aria-hidden="true"><use href="#turn"/></svg> Quick view</span>
                </button>
                <dialog class="design-modal" x-ref="preview" aria-label="{{ $item['name'] }}"
                        @close="viewing = false" @click.self="$el.close()" x-on:livewire:navigating.document="$el.close()">
                    <template x-if="viewing">
                        <x-products.viewer :design="$item" :title="$title" :slug="$slug" popup />
                    </template>
                </dialog>
            </li>
        @endforeach
    </ul>
</section>
