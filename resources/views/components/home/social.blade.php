@php
    $networks = [
        'Instagram' => 'https://www.instagram.com/',
        'TikTok' => 'https://www.tiktok.com/',
        'LinkedIn' => 'https://www.linkedin.com/',
        'Facebook' => 'https://www.facebook.com/',
        'Twitter' => 'https://x.com/',
    ];
@endphp

<section id="social" class="social-band home-light" aria-labelledby="social-title"
         x-data="{ paused: false, visible: false }"
         x-intersect:enter="visible = true" x-intersect:leave="visible = false"
         :data-motion="visible && !paused ? 'playing' : 'paused'">
    <x-social-icons />
    <div class="home-inner">
        <h2 id="social-title">Our Social Accounts</h2>
        <div class="social-window">
            <div class="social-track" id="social-track">
                {{-- A second copy closes the loop without repeating keyboard stops. --}}
                @foreach ([false, true] as $duplicate)
                    <ul role="list" @if ($duplicate) aria-hidden="true" @endif>
                        @foreach ($networks as $name => $url)
                            <li>
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                                   @if ($duplicate) tabindex="-1" @endif>
                                    <svg aria-hidden="true" width="36" height="36" viewBox="0 0 24 24">
                                        <use href="#social-{{ strtolower($name) }}" />
                                    </svg>
                                    {{ $name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
        <button type="button" class="social-toggle" aria-controls="social-track"
                @click="paused = !paused"
                :aria-label="paused ? 'Resume social media scrolling' : 'Pause social media scrolling'">
            <svg class="icon" aria-hidden="true"><use :href="paused ? '#play' : '#pause'" /></svg>
        </button>
    </div>
</section>
