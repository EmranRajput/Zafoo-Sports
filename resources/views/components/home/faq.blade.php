@php
  $topics = [
      'Football Uniforms' => [
          'What comes in an American football uniform?' =>
              'Our JR Cubs and Venom kits pair a game jersey with matching padded pants. The JR Cubs design carries the sleeve stripes down the sides of the pants.',
          'What’s the minimum order for football uniforms?' =>
              'Our minimum is 50 pieces per style or design. You can mix sizes within those 50 pieces, so tell us how many jerseys and pants you need in each size.',
          'Can we add player names and numbers to our jerseys?' =>
              'Yes. Send a roster with each player’s name, jersey number and size on the same line. Use the exact spelling you want on the back of each jersey.',
          'How do we match our team colors and helmet logo?' =>
              'Share your logo artwork and team color codes. If you don’t have the codes, send a clear photo of your helmet or current uniform as a reference for the sample.',
      ],
      'Basketball Uniforms' => [
          'Can the shorts match our basketball jersey design?' =>
              'Yes. We can carry the jersey colors, trim and side graphics onto the shorts. The Aztecs kit shows how the same chevron pattern looks on both pieces.',
          'Can players choose different jersey and shorts sizes?' =>
              'Yes. List both sizes next to each player’s number. For example, a player can wear a large jersey with medium shorts.',
          'Can we review a basketball uniform sample first?' =>
              'Yes. Include the jersey and shorts sizes you’d like to try in your quote request. We’ll confirm the sample cost and timing so you can check the fit and artwork before production.',
          'How do we get a quote for home and away uniforms?' =>
              'List the quantities for each colorway separately. Include the team logo, player numbering, delivery city and first game date so we can price both designs.',
      ],
      'Hoodies & Joggers' => [
          'What’s included in a team warmup set?' =>
              'The FBU warmup set includes a pullover hoodie with a printed hood lining and cuffed joggers. The graphics on the sleeves repeat down the legs.',
          'Where can we put our logo on hoodies and joggers?' =>
              'Common choices are the chest or sleeve of the hoodie and the upper thigh of the joggers. Tell us where you’d like the logo and how large it should be.',
          'Can each hoodie have a different player number?' =>
              'Yes. Send the number and hoodie size for each player. If the joggers also need numbers, mark that on the roster so we can match each pair.',
          'How do we choose sizes for a team warmup order?' =>
              'Measure a hoodie and joggers that fit well. Share the chest width and sleeve length for the hoodie, plus the waist and inseam for the joggers. Include the units you used.',
      ],
      'Varsity Jackets' => [
          'Can you add our school crest to a varsity jacket?' =>
              'Yes. Send your crest and the size you want it to appear on the jacket. We can review the fine details and recommend embroidery or a patch.',
          'Can we order track pants to match our jackets?' =>
              'Yes. The Steinbeck set pairs a snap-front jacket with track pants that repeat the jacket stripes. Include separate jacket and pants sizes for each team member.',
          'What should we check on a varsity jacket sample?' =>
              'Try it over the layers you plan to wear. Check the shoulder fit, sleeve length and ribbed cuffs, then review the crest placement with the jacket snapped closed.',
          'When should we order jackets for an awards night?' =>
              'Share your event date, quantity and delivery address when you request a quote. Production time depends on the design and sample approval. We’ll estimate shipping separately so you can plan around the event.',
      ],
  ];
@endphp

<section class="home-band home-light faq" id="faq" aria-labelledby="faq-title"
  x-data="{
    category: 'All',
    allOpen: false,
    showQuestions(category, expand = false) {
      this.category = category
      this.$refs.questions.querySelectorAll('details').forEach(item => item.open = expand)
    }
  }">
  <div class="home-inner">
    <div class="faq-heading">
      <p>FAQ</p>
      <h2 id="faq-title">Questions? We have answers.</h2>
      <p>Quick answers to what teams ask us most.
        <button type="button" x-cloak aria-controls="faq-list" :aria-expanded="String(allOpen)"
          @click="showQuestions('All', !allOpen)" x-text="allOpen ? 'Collapse all FAQs' : 'See all FAQs'">See all FAQs</button>
      </p>
    </div>

    <div x-cloak class="faq-filters" role="group" aria-label="Filter questions by product">
      @foreach (['All', ...array_keys($topics)] as $category)
        <button type="button" aria-controls="faq-list" :aria-pressed="String(category === @js($category))"
          @click="showQuestions(@js($category))">{{ $category }}</button>
      @endforeach
    </div>

    <div class="faq-list" id="faq-list" x-ref="questions"
      @toggle.capture="allOpen = !$el.querySelector('details:not([open])')">
      @foreach ($topics as $category => $questions)
        @foreach ($questions as $question => $answer)
          <details data-category="{{ $category }}" :hidden="category !== 'All' && category !== $el.dataset.category">
            <summary>{{ $question }}<span aria-hidden="true"></span></summary>
            <p>{{ $answer }}</p>
          </details>
        @endforeach
      @endforeach
    </div>

    <div class="faq-actions">
      <a href="#request-quote">Ask us a question <svg class="icon" aria-hidden="true"><use href="#arrow"/></svg></a>
      <x-whatsapp-link>Chat on WhatsApp</x-whatsapp-link>
    </div>
  </div>
</section>
