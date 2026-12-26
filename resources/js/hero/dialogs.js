const icon = (id) => `<svg aria-hidden="true" class="icon"><use href="#${id}"/></svg>`;

export function createDialogs({
  $,
  $$,
  on,
  signal,
  panel,
  smallScreen,
  reduced,
  items,
  updateClock,
  chooseKit,
  focusViewer,
  stopForChoice,
  positionDetails,
  garments,
}) {
  const { state, selection, item, makeKit, reveal } = garments;
  const panelBody = $('#panelBody');
  let resetReel = () => {},
    lastTrigger = null;

  const titles = (kick, title) =>
    `<p class="eyebrow"><i class="slashes"></i>${kick}</p><h2 id="panel-title">${title}</h2>`;
  function closePanel() {
    resetReel();
    panel.close();
  }
  on($('.close'), 'click', closePanel);
  on(panel, 'click', (e) => {
    if (e.target !== panel) return;
    const r = panel.getBoundingClientRect();
    if (e.clientX < r.left || e.clientY < r.top || e.clientX > r.right || e.clientY > r.bottom) closePanel();
  });
  on(panel, 'close', () => {
    resetReel();
    if (panel.open) return;
    panelBody.replaceChildren();

    positionDetails();
    updateClock();
    if (lastTrigger?.offsetWidth) lastTrigger.focus({ preventScroll: true });
    else if (smallScreen.matches) $('.menu-toggle').focus({ preventScroll: true });
  });
  function openPage(to, source) {
    if (!panel.open) lastTrigger = source;
    if (to === 'quote' || to === 'visit') stopForChoice();
    resetReel();
    resetReel = () => {};
    panel.dataset.page = to;
    if (to === 'process' || to === 'about') info(to);
    else if (to === 'quote' || to === 'visit') inquiryForm(to);
    else if (to === 'reel') reel();
    else return;
    if (!panel.open) {
      panel.showModal();
    }
    updateClock();
    $('.close').focus({ preventScroll: true });
    panel.scrollTop = 0;
  }
  function info(which) {
    const process = which === 'process';
    panelBody.innerHTML = `<div class="info content">
    ${titles('Zafoo Sports', process ? 'How it’s made' : 'About us')}
    ${
      process
        ? `<div class="steps">
      <section><i class="process-photo"></i><div><h3>Cutting</h3><p>We cut the fabric into panels for the jersey and pants in each player’s size.</p></div></section>
      <section><i class="process-photo"></i><div><h3>Stitching</h3><p>We join the panels, sew the seams and finish the sleeves, neck and waistband.</p></div></section>
      <section><i class="process-photo"></i><div><h3>Quality Check</h3><p>We check measurements, stitching, team logos and player numbers against your order.</p></div></section>
    </div>`
        : `<p class="description">Zafoo Sports manufactures and exports custom uniforms for American football and basketball teams. We also make matching shorts, hoodies, warmups and varsity jackets.</p>
    <p class="description">Explore the five kits and select a detail marker to see the fabric, stitching and graphics up close.</p>`
    }
    <div class="actions"><button type="button" class="cta" data-action="quote">Get a quote</button></div>
  </div>`;
  }
  function inquiryForm(type) {
    const visit = type === 'visit';
    panelBody.innerHTML = `<form id="${type}" class="content">
    ${visit ? titles('Sialkot, Pakistan', 'Factory visit') : titles('Team orders', 'Get a quote')}
    <p class="description"></p>
    <div class="fields">
      <div class="pair">
        ${
          visit
            ? `<label>Your name<input name="name" maxlength="80" autocomplete="name" required pattern=".*\\S.*" placeholder="Full name"></label>
             <label>Preferred visit date<input name="date" type="date" required></label>`
            : `<label>Team or organization<input name="team" maxlength="120" autocomplete="organization" required pattern=".*\\S.*" placeholder="Team name"></label>
             <label>Quantity<input name="quantity" type="number" min="1" max="99999" step="1" placeholder="24" inputmode="numeric" required></label>`
        }
      </div>
      <label>Contact email<input name="email" type="email" maxlength="254" autocomplete="email" placeholder="coach@example.com" required></label>
      <label>${visit ? 'Visit' : 'Order'} notes <span class="optional">Optional</span><textarea rows="2" name="notes" placeholder="${visit ? 'Group size, preferred time…' : 'Sizes, delivery date…'}" maxlength="1200"></textarea></label>
    </div>
    <div class="actions">
      ${visit ? '' : '<button class="cta" type="button" id="continueQuote">Continue to quote form</button>'}
      <button class="cta${visit ? '' : ' sub-action'}" type="submit">${visit ? 'Copy visit request' : 'Copy inquiry'}</button>
      <p class="notice">${visit ? 'Copy these details to share with Zafoo Sports. Nothing is sent online.' : 'Review your request before submitting, or copy it to share.'}</p>
    </div>
    <div role="status" id="copyStatus"></div>
  </form>`;
    const form = $('form', panelBody);
    const status = $('#copyStatus');
    $('.description', form).textContent = visit
      ? 'Choose a preferred date to share with Zafoo Sports. Please wait for confirmation before visiting.'
      : item().name;
    if (visit) {
      const today = new Date();
      today.setMinutes(today.getMinutes() - today.getTimezoneOffset());
      form.elements.date.min = today.toISOString().slice(0, 10);
    } else {
      const destination = $('.quote-form');
      const quote = window.Livewire.find(destination.getAttribute('wire:id'));
      const fields = ['team', 'email', 'quantity', 'notes'];
      for (const field of fields) form.elements[field].value = quote[field];

      $('#continueQuote').onclick = async () => {
        if (quote.submitted) await quote.startAnother();
        if (signal.aborted || !form.isConnected) return;
        // Keep the draft in the browser until the customer submits the full form.
        for (const field of fields) quote.$set(field, form.elements[field].value, false);
        quote.$set('product', item().fit, false);
        on(
          panel,
          'close',
          () => {
            const next = $(':invalid', destination) || $('#quote-product');
            next?.focus({ preventScroll: true });
            destination.scrollIntoView({ block: 'center', behavior: reduced.matches ? 'instant' : 'smooth' });
          },
          { once: true },
        );
        closePanel();
      };
    }
    form.oninput = () => {
      status.textContent = '';
    };
    form.onsubmit = async (event) => {
      event.preventDefault();
      const data = new FormData(form);
      const details = visit
        ? [
            'Zafoo Sports | Factory visit request',
            'Name: ' + data.get('name').trim(),
            'Preferred date: ' + data.get('date'),
          ]
        : [
            'Zafoo Sports | Team quote request',
            'Kit: ' + item().name,
            'Team: ' + data.get('team').trim(),
            'Quantity: ' + data.get('quantity'),
          ];
      const text = [
        ...details,
        'Email: ' + data.get('email').trim(),
        data.get('notes').trim() && 'Notes: ' + data.get('notes').trim(),
      ]
        .filter(Boolean)
        .join('\n');
      try {
        await navigator.clipboard.writeText(text);
        status.textContent = visit ? 'Visit request copied.' : 'Inquiry copied.';
      } catch {
        status.textContent = 'Copying is unavailable. Please copy your details manually.';
      }
    };
  }
  function reel() {
    const start = selection.index;
    const length = items.length;
    let index = start,
      elapsed = 0,
      prev = 0,
      raf = 0,
      playing = !reduced.matches;
    panelBody.innerHTML = `<div class="film" role="group" aria-label="Teamwear showreel">
    <div class="scene"></div>
    <div class="transport">
      <button id="playback" class="circle"></button>
      <div class="chapters">${items.map((it, i) => `<button data-chapter="${i}" aria-label="Play ${it.name}"><span></span></button>`).join('')}</div>
      <button id="take" class="text-btn">View kit</button>
    </div></div>`;
    const frames = $$('.chapters span');
    const scene = $('.scene');
    function loadFrame() {
      scene.innerHTML = `<div class="film-copy">${titles('Zafoo Sports', items[index].label.replace(' ', '<br>'))}</div><div class="film-piece"></div>`;
      const featured = makeKit(index, state[index].upper, state[index].lower);
      $('.film-piece').append(featured);
      frames.forEach((f, i) => f.style.setProperty('--pct', i < index ? '100%' : '0%'));
      if (!reduced.matches) {
        reveal(featured);
        $('.film-copy').animate(
          [
            { transform: 'translateX(-50px)', opacity: 0 },
            { transform: 'translateX(0)', opacity: 1 },
          ],
          { duration: 520, easing: 'ease-out' },
        );
      }
      elapsed = 0;
      advance();
    }
    function advance() {
      const p = Math.min(elapsed / 3300, 1);
      frames[index].style.setProperty('--pct', p * 100 + '%');
      if (!reduced.matches) {
        $('.film-piece').style.transform = `rotate(${-3 + 6 * p}deg) scale(${0.93 + 0.07 * p})`;
      }
    }
    function tick(time) {
      if (!playing || signal.aborted) return;
      if (prev) elapsed += Math.min(time - prev, 100);
      prev = time;
      if (elapsed >= 3300) {
        index = (index + 1) % length;
        loadFrame();
      } else advance();
      raf = requestAnimationFrame(tick);
    }
    function play(flag) {
      playing = flag;
      prev = 0;
      cancelAnimationFrame(raf);
      $('#playback').innerHTML = icon(playing ? 'pause' : 'play');
      $('#playback').setAttribute('aria-label', playing ? 'Pause reel' : 'Play reel');
      if (playing) raf = requestAnimationFrame(tick);
    }
    $('#playback').onclick = () => play(!playing);
    $('#take').onclick = () => {
      chooseKit(index);
      if (lastTrigger?.closest('#portfolio')) on(panel, 'close', focusViewer, { once: true });
      closePanel();
    };
    $$('[data-chapter]').forEach(
      (btn) =>
        (btn.onclick = () => {
          index = Number(btn.dataset.chapter);
          loadFrame();
        }),
    );
    resetReel = () => {
      playing = false;
      cancelAnimationFrame(raf);
    };
    loadFrame();
    play(playing);
  }

  signal.addEventListener('abort', () => {
    resetReel();
    if (panel.open) panel.close();
    panelBody.replaceChildren();
  });
  return { openPage };
}
