@if ($number = \App\Support\WhatsApp::number())
    <a {{ $attributes }} href="https://wa.me/{{ $number }}" target="_blank" rel="noopener noreferrer">{{ $slot }}</a>
@endif
