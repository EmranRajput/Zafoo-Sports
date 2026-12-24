const digits = [
  'M0 10 10 0H49L59 10V90L49 100H10L0 90ZM19 17V83H40V17Z',
  'M6 10 20 0H40V83H52V100H6V83H19V21L6 28Z',
  'M0 10 10 0H49L59 10V49L49 59H19V83H40V75H59V100H0V52L10 42H40V17H19V25H0Z',
  'M0 10 10 0H49L59 10V42L51 50 59 58V90L49 100H10L0 90V75H19V83H40V59H21V42H40V17H19V25H0Z',
  'M32 0H54V59H60V76H54V100H35V76H0V57ZM35 24 16 59H35Z',
  'M0 0H59V17H19V41H49L59 51V90L49 100H10L0 90V75H19V83H40V58H0Z',
  'M0 10 10 0H49L59 10V25H40V17H19V41H49L59 51V90L49 100H10L0 90ZM19 58V83H40V58Z',
  'M0 0H59V19L29 100H8L39 17H19V29H0Z',
  'M0 10 10 0H49L59 10V42L51 50 59 58V90L49 100H10L0 90V58L8 50 0 42ZM19 17V42H40V17ZM19 59V83H40V59Z',
  'M0 10 10 0H49L59 10V90L49 100H10L0 90V75H19V83H40V59H10L0 49ZM19 17V42H40V17Z',
];

// A kit is always a pair. Every render uses the same crop data as the opening Blade view.
export function createGarments({ items, $, $$, reduced }) {
  const state = items.map(() => ({ upper: 'front', lower: 'front' }));
  const selection = { index: 0 };
  const current = () => state[selection.index];
  const item = () => items[selection.index];
  function makePart(i, kind, view) {
    const frame = items[i].views[view][kind === 'upper' ? 0 : 1];
    const withPrint = kind === 'upper' && view === 'back' && items[i].print;
    const part = document.createElement('span');
    part.className = 'part ' + kind;
    part.dataset.sheet = frame.sheet;
    part.dataset.view = view;
    part.style.cssText = frame.style;
    part.innerHTML = `<span class="travel"><span class="drift"><span class="fabric"></span>
    ${
      withPrint
        ? `<svg class="marking" viewBox="0 0 ${(frame.w * 600) / frame.h} 600" aria-hidden="true">
      <text class="lettering" x="50%" text-anchor="middle" stroke-width="2.2" stroke-linejoin="round" paint-order="stroke"></text>
      <g class="numerals" stroke-linejoin="miter" stroke-width="4.5" paint-order="stroke"></g>
    </svg>`
        : ''
    }
    </span></span>`;
    if (withPrint) addTeamPrint(part, items[i], frame);
    return part;
  }
  function makeKit(i, upper, lower = upper) {
    const spec = items[i];
    const kit = document.createElement('span');
    kit.className = 'kit';
    kit.dataset.fit = spec.fit;
    kit.dataset.view = upper === lower ? upper : 'mixed';
    kit.setAttribute('aria-hidden', 'true');
    kit.append(makePart(i, 'upper', upper), makePart(i, 'lower', lower));
    return kit;
  }
  // These back photos are blank, so restore the fixed team print from the catalog.
  function addTeamPrint(part, kit, frame) {
    const { size, y, width, stroke, fill = '#fffefa' } = kit.print;
    const sheet = $('.marking', part);
    const label = $('.lettering', part);
    const text = kit.team.toUpperCase();
    label.textContent = text;
    label.setAttribute('font-size', Math.min(53, Math.round(width / (text.length * 0.56))));
    label.setAttribute('y', y);
    label.setAttribute('lengthAdjust', 'spacingAndGlyphs');
    label.setAttribute('textLength', Math.min(width, text.length * 29));
    sheet.setAttribute('fill', fill);
    sheet.setAttribute('stroke', stroke);
    if (!kit.num) return;

    const nums = $('.numerals', part);
    const center = (300 * frame.w) / frame.h;
    const offset = (kit.num.length === 1 ? 29.5 : 65) * size;
    nums.setAttribute('transform', `translate(${center - offset} ${y + 23}) scale(${size})`);
    nums.innerHTML = Array.from(
      kit.num,
      (digit, j) => `<path d="${digits[digit]}" fill-rule="evenodd" transform="translate(${j * 71} 0)"/>`,
    ).join('');
  }
  // Each piece has its own entry path and settles on a common beat.
  // Only opacity and transforms animate. The final pose is defined in CSS.
  function reveal(kit, dir = 1, turning = false) {
    if (reduced.matches) return;
    $$('.travel', kit).forEach((layer, n) => {
      const x = (n ? 57 : 42) * dir,
        y = n ? 48 : -32,
        angle = (n ? 14 : -13) * dir;
      const start = turning
        ? 'perspective(850px) rotateY(69deg) scale(.95)'
        : `translate3d(${x}%,${y}%,0) rotate(${angle}deg) scale(.82)`;
      const settle = turning
        ? 'perspective(850px) rotateY(-3deg) scale(1)'
        : `translate3d(${-1.1 * dir}%,${n ? -1.8 : 1.4}%,0) rotate(${-angle * 0.07}deg) scale(1.007)`;
      layer.animate(
        [
          { opacity: 0, transform: start, easing: 'cubic-bezier(.18,.71,.23,1)' },
          { opacity: 1, offset: 0.51 },
          { transform: settle, offset: 0.75, easing: 'ease-out' },
          { opacity: 1, transform: 'none' },
        ],
        { duration: turning ? 530 : 860, delay: n * (turning ? 55 : 125), fill: 'backwards' },
      );
    });
  }

  return { state, selection, item, current, makePart, makeKit, reveal };
}
