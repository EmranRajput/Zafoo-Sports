<form class="quote-form" method="post" wire:submit="submit" aria-label="Request a quote">
  @if ($submitted)
    <div class="quote-wide quote-success" wire:key="quote-confirmation">
      <p role="status">Thank you. We received your quote request.</p>
      <button type="button" class="cta" wire:click="startAnother" wire:loading.attr="disabled">Request another quote</button>
    </div>
  @else
    <div class="quote-field" wire:key="quote-details">
      <label for="quote-team">Team or organization</label>
      <input id="quote-team" name="team" wire:model="team" type="text" autocomplete="organization"
             required maxlength="120" placeholder="Team name"
             @error('team') aria-invalid="true" aria-describedby="quote-team-error" @enderror>
      @error('team') <span class="quote-error" id="quote-team-error" role="alert">{{ $message }}</span> @enderror
    </div>
    <div class="quote-field">
      <label for="quote-email">Contact email</label>
      <input id="quote-email" name="email" wire:model="email" type="email" autocomplete="email"
             required maxlength="254" placeholder="coach@example.com"
             @error('email') aria-invalid="true" aria-describedby="quote-email-error" @enderror>
      @error('email') <span class="quote-error" id="quote-email-error" role="alert">{{ $message }}</span> @enderror
    </div>
    <div class="quote-field">
      <label for="quote-product">Product</label>
      <select id="quote-product" name="product" wire:model="product" required
              @error('product') aria-invalid="true" aria-describedby="quote-product-error" @enderror>
        <option value="" disabled>Select a product</option>
        @foreach ($products as $value => $label)
          <option value="{{ $value }}">{{ $label }}</option>
        @endforeach
      </select>
      @error('product') <span class="quote-error" id="quote-product-error" role="alert">{{ $message }}</span> @enderror
    </div>
    <div class="quote-field">
      <label for="quote-quantity">Quantity</label>
      <input id="quote-quantity" name="quantity" wire:model="quantity" type="number" inputmode="numeric"
             required min="1" max="99999" step="1" placeholder="24"
             @error('quantity') aria-invalid="true" aria-describedby="quote-quantity-error" @enderror>
      @error('quantity') <span class="quote-error" id="quote-quantity-error" role="alert">{{ $message }}</span> @enderror
    </div>
    <div class="quote-field quote-wide">
      <label for="quote-notes">Order notes (optional)</label>
      <textarea id="quote-notes" name="notes" wire:model="notes" rows="3" maxlength="1200"
                placeholder="Team colors, sizes, delivery location and preferred date"
                @error('notes') aria-invalid="true" aria-describedby="quote-notes-error" @enderror></textarea>
      @error('notes') <span class="quote-error" id="quote-notes-error" role="alert">{{ $message }}</span> @enderror
    </div>
    @error('request') <p class="quote-error quote-wide" role="alert">{{ $message }}</p> @enderror
    <button type="submit" class="cta quote-wide" wire:loading.attr="disabled" wire:target="submit">
      <span wire:loading.remove wire:target="submit">Request a Quote <svg class="icon" aria-hidden="true"><use href="#diagonal"/></svg></span>
      <span wire:loading wire:target="submit">Submitting…</span>
    </button>
  @endif
</form>
