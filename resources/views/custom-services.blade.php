@php
    $services = config('custom-services');
    $number = \App\Support\WhatsApp::number();
    $description = 'Design custom team uniforms and warmups with Zafoo Sports in Sialkot. Explore sizing, private labels, printing, embroidery, cut and sew, and international shipping.';
@endphp
<x-content-page title="Custom Services" :description="$description"
                :image="asset('media/services/design.webp')" :image-alt="$services['design']['alt']">
    <section class="services-intro" id="home" aria-labelledby="services-title">
        <p class="services-kicker">Custom Services</p>
        <h1 id="services-title">Everything <mark>Custom</mark><br>Under One Roof</h1>
        <p class="services-summary">Design your teamwear with Zafoo Sports. Choose the fit, labels, prints and embroidery, then let us cut, sew and ship your order.</p>
        <nav class="services-index" aria-label="Explore our custom services">
            @foreach ($services as $slug => $item)
                <a href="#{{ $slug }}">{{ $item['title'] }}</a>
            @endforeach
        </nav>
        <a class="service-button" href="#request-quote">Get a Quote <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg></a>
    </section>

    <div class="services-catalog">
        <div class="services-inner">
            @foreach ($services as $slug => $item)
                <article class="service-card" id="{{ $slug }}" aria-labelledby="{{ $slug }}-title">
                    <div class="service-photo">
                        <img src="{{ asset('media/services/'.$slug.'.webp') }}"
                             srcset="{{ asset('media/services/'.$slug.'-sm.webp') }} 600w, {{ asset('media/services/'.$slug.'-md.webp') }} 800w, {{ asset('media/services/'.$slug.'.webp') }} 1200w"
                             sizes="(max-width: 50rem) 86vw, (max-width: 117rem) 44vw, 51rem"
                             width="1200" height="756" alt="{{ $item['alt'] }}"
                             @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif decoding="async">
                        <span aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                    </div>
                    <div class="service-copy">
                        <h2 id="{{ $slug }}-title">{{ $item['title'] }}</h2>
                        <ul role="list">
                            @foreach ($item['points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                        <a class="service-button" href="#request-quote"
                           @click="$dispatch('service-selected', @js($item['title']))">{{ $item['action'] }}</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    <x-home.design-gallery />

    <section class="service-banner" aria-labelledby="start-title">
        <div>
            <h2 id="start-title">Ready to start your brand?</h2>
            <p>Start with 50 pieces per style or design. Mix sizes to fit your team.</p>
        </div>
        <a class="service-button" href="#request-quote">Get a Quote <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg></a>
    </section>

    <section class="service-contact" id="request-quote" aria-labelledby="contact-title">
        <div class="services-inner">
            <div class="contact-panel">
                <h2 id="contact-title">Contact Us</h2>
                @if ($number)
                    <x-services.contact-form :number="$number" :services="$services" />
                @else
                    <a class="service-button" href="{{ route('home') }}#request-quote" wire:navigate>Request a Quote</a>
                @endif
            </div>
            <aside class="contact-panel" aria-labelledby="office-title">
                <h2 id="office-title">Head Office</h2>
                <dl class="office-details">
                    <div>
                        <dt>
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.7"/></svg>
                            Address
                        </dt>
                        <dd>Zafoo Sports<br>Sialkot, Punjab, Pakistan</dd>
                    </div>
                    @if ($number)
                        <div>
                            <dt>
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h5l2 5-3 2c1 3 4 6 7 7l2-3 5 2v5C12 23 1 12 3 3Z"/></svg>
                                Phone
                            </dt>
                            <dd><a href="tel:+{{ $number }}">+{{ preg_replace('/^(92)(\d{3})(\d{7})$/', '$1 $2 $3', $number) }}</a></dd>
                        </div>
                        <div>
                            <dt>
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 11.5a9 9 0 0 1-9 9 10 10 0 0 1-4-.9L3 21l1.5-5A9 9 0 1 1 21 11.5Z"/><path d="M8 10h8m-8 4h5"/></svg>
                                WhatsApp
                            </dt>
                            <dd><x-whatsapp-link>Chat with Zafoo Sports <svg class="icon" aria-hidden="true"><use href="#diagonal"/></svg></x-whatsapp-link></dd>
                        </div>
                    @endif
                </dl>
            </aside>
        </div>
    </section>
</x-content-page>
