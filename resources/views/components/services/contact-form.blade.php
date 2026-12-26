@props(['number', 'services', 'selection' => '', 'label' => 'Service', 'design' => ''])

<form class="service-form" method="get" action="https://wa.me/{{ $number }}" target="_blank" rel="noopener noreferrer"
      aria-label="Custom {{ strtolower($label) }} inquiry" aria-describedby="service-contact-help"
      x-cloak x-data="{ service: @js($selection), design: @js($design) }" @service-selected.window="service = $event.detail"
      @design-selected.window="design = $event.detail; service = @js($selection)"
      @submit="$refs.draft.value = [
          'Hi Zafoo Sports, I’d like a quote for ' + (service || 'custom teamwear') + '.',
          design && 'Design: ' + design,
          'Name: ' + $refs.first.value.trim() + ' ' + $refs.last.value.trim(),
          $refs.company.value.trim() && 'Company: ' + $refs.company.value.trim(),
          'Email: ' + $refs.email.value.trim(),
          'Country: ' + $refs.country.value.trim(),
          'Phone: ' + $refs.phone.value.trim(),
          $refs.message.value.trim()
      ].filter(Boolean).join('\n')">
    <p class="service-wide" id="service-contact-help">Review your details in WhatsApp and tap Send to share your request with us.</p>
    {{-- Only the combined draft is submitted. The browser encodes it once for WhatsApp. --}}
    <input type="hidden" name="text" x-ref="draft">
    <div class="service-field">
        <label for="service-first">First name *</label>
        <input id="service-first" x-ref="first" type="text" autocomplete="given-name" required maxlength="60" pattern=".*\S.*">
    </div>
    <div class="service-field">
        <label for="service-last">Last name *</label>
        <input id="service-last" x-ref="last" type="text" autocomplete="family-name" required maxlength="60" pattern=".*\S.*">
    </div>
    <div class="service-field">
        <label for="service-email">Email *</label>
        <input id="service-email" x-ref="email" type="email" autocomplete="email" required maxlength="254">
    </div>
    <div class="service-field">
        <label for="service-company">Company name</label>
        <input id="service-company" x-ref="company" type="text" autocomplete="organization" maxlength="120">
    </div>
    <div class="service-field">
        <label for="service-country">Country *</label>
        <input id="service-country" x-ref="country" type="text" autocomplete="country-name" required maxlength="90" pattern=".*\S.*">
    </div>
    <div class="service-field">
        <label for="service-phone">Phone *</label>
        <input id="service-phone" x-ref="phone" type="tel" autocomplete="tel" required maxlength="25"
               placeholder="+92 300 1234567" pattern="\+?(?:[\s\(\).\-]*[0-9]){7,15}" title="Enter 7 to 15 digits, including your country code.">
    </div>
    <div class="service-field service-wide">
        <label for="service-choice">{{ $label }}</label>
        <select id="service-choice" x-model="service" @change="design = ''">
            <option value="">General inquiry</option>
            @foreach ($services as $item)
                <option value="{{ $item['title'] }}" @selected($selection === $item['title'])>{{ $item['title'] }}</option>
            @endforeach
        </select>
        @if ($label === 'Product')
            <div class="chosen-design" x-show="design">
                <span x-text="design"></span>
                <button type="button" aria-label="Remove selected design" @click="design = ''"><svg class="icon" aria-hidden="true"><use href="#close"/></svg></button>
            </div>
        @endif
    </div>
    <div class="service-field service-wide">
        <label for="service-message">Message</label>
        <textarea id="service-message" x-ref="message" rows="4" maxlength="900"
                  placeholder="Tell us about your team, styles, quantities and delivery date."></textarea>
    </div>
    <button type="submit" class="service-button service-wide" disabled :disabled="false">
        Continue on WhatsApp <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg>
    </button>
</form>
<noscript><x-whatsapp-link class="service-button">Chat on WhatsApp</x-whatsapp-link></noscript>
