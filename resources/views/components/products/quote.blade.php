@props(['selection' => '', 'design' => ''])
@php($number = \App\Support\WhatsApp::number())

<section class="product-quote" id="request-quote" aria-labelledby="product-quote-title">
    <div>
        <h2 id="product-quote-title">Get a Quote</h2>
        <p>Tell us how many pieces you need, where to ship them and when you need them. Include your team colors and any player names or numbers.</p>
        <p>Need a different style? See <a href="{{ route('home') }}#apparel-manufacturers" wire:navigate>more apparel options</a> or describe your design in the message.</p>
    </div>
    <div class="contact-panel">
        @if ($number)
            <x-services.contact-form :number="$number" :services="config('products')" :selection="$selection" :design="$design" label="Product" />
        @else
            <a class="service-button" href="{{ route('home') }}#request-quote" wire:navigate>Request a Quote</a>
        @endif
    </div>
</section>
