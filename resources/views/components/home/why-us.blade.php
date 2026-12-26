@php
    $reasons = [
        [
            'title' => 'Small Order Production',
            'text' => 'Start with 50 pieces per style or design. You can mix sizes in one order, so a new team or brand can get started with a small run.',
            'photo' => 'small-orders',
            'alt' => 'A tailor sorting a small batch of garments at a worktable',
        ],
        [
            'title' => 'Eco-Friendly Fabrics',
            'text' => 'Looking for organic cotton or recycled fibers? Tell us which fabric you prefer so we can check availability before you order.',
            'photo' => 'fabric-tags',
            'alt' => 'Paper hangtags with green leaves on fabric samples',
        ],
        [
            'title' => 'Quality Assurance',
            'text' => 'Before packing, we check the measurements and stitching against your approved sample and match each player number to your roster.',
            'photo' => 'quality-check',
            'alt' => 'Measuring the chest width of a teal hoodie',
        ],
        [
            'title' => 'Customizable Clothing',
            'text' => 'Choose your team colors, collar and trim. Send us your artwork and show us where you want your crest, names and numbers.',
            'photo' => 'jacket-design',
            'alt' => 'Technical sketch showing the seams and pockets of a hooded jacket',
        ],
        [
            'title' => '24/7 Customer Support',
            'text' => 'Need to update a size or check on a sample? Our team is available around the clock to answer questions about your order.',
            'photo' => 'support',
            'alt' => 'A team reviewing garment designs around a table',
        ],
        [
            'title' => 'Fast Shipping',
            'text' => 'Planning for your first game? Share your city and deadline so we can check shipping options and estimate delivery time.',
            'photo' => 'shipping',
            'alt' => 'A red freight truck carrying a shipping container at a port',
        ],
    ];
@endphp

<section class="home-band home-light why-us" id="why-us" aria-labelledby="why-us-title">
  <div class="home-inner">
    <h2 id="why-us-title">Wondering Why Us !!</h2>
    <ul class="why-us-grid" role="list">
      @foreach ($reasons as $reason)
        @php($image = asset('media/why-us/'.$reason['photo']))
        <li>
          <img src="{{ $image }}.webp" srcset="{{ $image }}-sm.webp 280w, {{ $image }}.webp 500w" sizes="auto, 280px"
               alt="{{ $reason['alt'] }}" width="500" height="500" loading="lazy" decoding="async">
          <div>
            <h3>{{ $reason['title'] }}</h3>
            <p>{{ $reason['text'] }}</p>
          </div>
        </li>
      @endforeach
    </ul>
    <p class="why-us-belief">We believe a happy worker means a happy customer.</p>
  </div>
</section>
