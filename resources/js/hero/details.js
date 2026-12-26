import football from '../../hero/images/football.webp';
import bottoms from '../../hero/images/bottoms.webp';

const originalSheets = { football, bottoms };

// All coordinates refer to the unrotated, cropped piece, in percent.
// Every view has one upper and one lower feature. Only visible design details
// are listed here. No unverified fibre content or performance claims.
const detail = (x, y, title, line) => ({ x, y, title, line });
export const features = {
  football: {
    side: [detail(48, 31, 'Sleeve bands', 'Red between two white stripes'), detail(33, 22, 'Paw crest', 'Above the hip pad')],
    front: [
      detail(19, 31, 'Mesh fabric', 'Perforated chest panel'),
      detail(76, 78, 'Knee padding', 'Contoured panels'),
    ],
    back: [
      detail(10, 29, 'Sleeve bands', 'Contrast stripes'),
      detail(95, 58, 'Side stripes', 'Color-matched trim'),
    ],
  },
  court: {
    side: [detail(54, 32, 'Armhole trim', 'Yellow binding'), detail(57, 48, 'Arrow graphic', 'Centered on the side stripe')],
    front: [
      detail(28, 13, 'Contrast trim', 'Scoop neckline'),
      detail(82, 49, 'Side graphics', 'Matching motifs'),
    ],
    back: [
      detail(14, 16, 'Armhole trim', 'Contrast binding'),
      detail(74, 94, 'Contrast hem', 'Double border'),
    ],
  },
  hoodie: {
    side: [detail(62, 46, 'Sleeve print', 'Red and black slashes'), detail(45, 16, 'Pocket opening', 'Black edging')],
    front: [
      detail(43, 14, 'Hood lining', 'Repeating crest'),
      detail(80, 52, 'Leg graphics', 'Matching slashes'),
    ],
    back: [detail(50, 17, 'Paneled hood', 'Center seam'), detail(79, 95, 'Ankle cuffs', 'Tapered leg')],
  },
  varsity: {
    side: [detail(57, 36, 'Sleeve patch', 'White wing emblem'), detail(54, 54, 'Track stripes', 'Twin white lines on red')],
    front: [detail(10, 39, 'Sleeve crest', 'Team emblem'), detail(73, 22, 'Monogram', 'Team initial')],
    back: [
      detail(46, 7, 'Striped collar', 'Ribbed trim'),
      detail(92, 54, 'Track stripes', 'Full-length trim'),
    ],
  },
  venom: {
    front: [detail(50, 22, 'Team crest', 'V-neck detail'), detail(77, 81, 'Knee padding', 'Shaped panels')],
    side: [detail(23, 22, 'Team emblem', 'Chest placement'), detail(70, 28, 'Leg crest', 'Side placement')],
    back: [detail(16, 19, 'Sleeve bands', 'Contrast stripes'), detail(90, 69, 'Side panels', 'Striped trim')],
  },
};

export function createDetails({ root, $, $$, reduced, on, signal, panel, stopForChoice, untilt }) {
  // The registration points live inside the moving fabric. Each leader starts
  // at the projected screen position, even during a tilt or change of angle.
  const detailsLayer = $('#kitDetails');
  const compactDetails = matchMedia(
    '(max-width:1023px), (max-height:599px), (max-width:1200px) and (orientation:portrait)',
  );
  const detailPoints = [];
  let activePoint = null,
    trackingFrame = 0,
    lastUpdate = 0,
    settleUntil = 0;
  const rig = $('.display-rig');
  function setDetailFocus(point) {
    if (activePoint) {
      activePoint.node.classList.remove('expanded');
      activePoint.button.setAttribute('aria-expanded', 'false');
      activePoint.zoom.replaceChildren();
    }
    activePoint = point;
    detailsLayer.classList.toggle('inspecting', !!point);
    rig.classList.toggle('is-inspecting', !!point);
    if (point) {
      stopForChoice();
      untilt();
      settleUntil = performance.now() + 430;
      const { node, button, zoom, info, part } = point;
      const crop = part.cloneNode(true);
      $$('.register, .turn-piece', crop).forEach((el) => el.remove());
      // Keep the already visible preview in the lens until the sharper sheet
      // decodes. A late download must never replace a newer selection.
      const fabric = $('.fabric', crop);
      const preview = $('img', fabric);
      if (preview && originalSheets[part.dataset.sheet]) {
        const original = new Image();
        original.src = originalSheets[part.dataset.sheet];
        original.decode().then(() => {
          if (signal.aborted || !zoom.contains(crop)) return;
          fabric.style.removeProperty('background-image');
          preview.remove();
        }).catch(() => { /* Keep the preview if the full sheet is unavailable. */ });
      }
      crop.style.transformOrigin = info.x + '% ' + info.y + '%';
      crop.style.transform = 'translate(-' + info.x + '%,-' + info.y + '%)';
      zoom.replaceChildren(crop);
      button.setAttribute('aria-expanded', 'true');
      node.classList.remove('arrive');
      node.classList.add('expanded');
    }
    positionDetails();
  }
  function updateDetails(kit, animate, turning) {
    const initial = !detailPoints.length;
    activePoint = null;
    rig.classList.remove('is-inspecting');
    detailsLayer.classList.remove('inspecting');
    // Discard any annotations from a Livewire snapshot on the initial mount.
    if (initial) detailsLayer.replaceChildren();
    ['upper', 'lower'].forEach((side, n) => {
      const part = $('.' + side, kit);
      const previous = detailPoints[n];
      if (previous?.part === part) return;
      const info = features[kit.dataset.fit][part.dataset.view][n];
      const anchor = document.createElement('span');
      anchor.className = 'register';
      anchor.style.left = info.x + '%';
      anchor.style.top = info.y + '%';
      $('.drift', part).append(anchor);
      const node = document.createElement('div');
      node.className = 'detail ' + side;
      if (animate && !reduced.matches) node.classList.add('arrive');
      node.style.setProperty('--delay', (turning ? 430 : 765) + n * 305 + 'ms');
      node.innerHTML = `<svg class="leader" aria-hidden="true"><path pathLength="1"/></svg>
      <button type="button" class="spot" aria-expanded="false" aria-controls="note-${side}">
        <span class="beacon" aria-hidden="true"></span>
        <span class="lens" aria-hidden="true"></span>
      </button>
      <div class="feature-copy" id="note-${side}"><div class="feature-title"></div><div class="feature-line"></div></div>`;
      const label = $('.feature-copy', node),
        button = $('.spot', node);
      $('.feature-title', node).textContent = info.title;
      $('.feature-line', node).textContent = info.line;
      button.setAttribute('aria-label', info.title + ' — ' + info.line);
      const point = {
        part,
        info,
        anchor,
        node,
        label,
        button,
        zoom: $('.lens', node),
        path: $('path', node),
        last: '',
      };
      // A floating point can travel between press and release.
      button.onpointerdown = (event) => {
        if (event.isPrimary && event.button === 0) button.setPointerCapture(event.pointerId);
      };
      button.onclick = () => setDetailFocus(activePoint === point ? null : point);
      label.onclick = () => button.click();
      detailPoints[n] = point;
      if (previous) previous.node.replaceWith(node);
      else detailsLayer.append(node);
    });
    // The first measurement runs when the opening media is visible.
    if (!initial) {
      settleUntil = performance.now() + 1100;
      positionDetails();
    }
  }
  function positionDetails() {
    if (signal.aborted || detailsLayer.hidden || document.hidden || root.classList.contains('viewer-away')) return;
    const box = rig.getBoundingClientRect();
    const s = box.width;
    if (!s || !detailPoints.length) return;
    const compact = compactDetails.matches;
    const container = $('.mainstage').getBoundingClientRect();
    const copy = $('.copy').getBoundingClientRect();
    const copyEdge = copy.bottom > box.top ? copy.right - box.left + 8 : 0;
    // Keep the magnified detail inside the stage and clear of the view controls.
    // Read its unscaled size only on open or resize, outside the animation loop.
    const inset = activePoint ? activePoint.zoom.offsetWidth / 2 + 6 : 0;
    const controlsTop = activePoint ? $('.viewer-actions').getBoundingClientRect().top - box.top : s;
    const sizes = detailPoints.map((p) => [p.label.offsetWidth, p.label.offsetHeight]);
    detailPoints.forEach((point, n) => {
      const [w, h] = sizes[n];
      const stacked = compact && s < 300;
      const below = n === 1 && (compact || point.info.y > 40);
      let left, top;
      if (compact) {
        // Opposite corners leave the two tap targets clear of the captions.
        left = n ? 0 : Math.max(0, s - w);
        top = below ? s - h : 0;
      } else {
        // Anchor the lower callout at the nearest end of the pants, clear of the selector.
        left = n ? s * 1.06 - w : -w * 0.58;
        top = n ? (below ? 1.02 : 0.015) * s : Math.max(-h - 4, container.top - box.top + 4);
      }
      if (point === activePoint) {
        const reserveLabel = !compact || stacked;
        point.limits = {
          left: Math.max(0, copyEdge) + inset,
          right: s - inset,
          top: Math.max(0, reserveLabel && !below ? top + h : 0) + inset,
          bottom: Math.min(s, controlsTop, below ? top : s) - inset,
        };
      }
      point.label.style.left = left + 'px';
      point.label.style.top = top + 'px';
      const onLeft = compact ? !!n : !n;
      point.elbow = onLeft ? left + w : left;
      point.end = onLeft ? left : left + w;
      point.lineY = below ? top - 3 : top + h;
      point.last = '';
    });
    trackDetails();
  }
  function trackDetails(time) {
    if (trackingFrame) cancelAnimationFrame(trackingFrame);
    trackingFrame = 0;
    if (
      signal.aborted ||
      detailsLayer.hidden ||
      document.hidden ||
      panel.open ||
      root.classList.contains('viewer-away') ||
      !detailPoints.length
    )
      return;
    // Float is slow. Keep turns and active mouse tilt at the display rate.
    if (time && time > settleUntil && time - lastUpdate < 32 && !rig.matches(':hover')) {
      trackingFrame = requestAnimationFrame(trackDetails);
      return;
    }
    lastUpdate = time ?? 0;
    const origin = rig.getBoundingClientRect();
    const centers = detailPoints.map((point) => point.anchor.getBoundingClientRect());
    detailPoints.forEach((p, i) => {
      let x = centers[i].left - origin.left,
        y = centers[i].top - origin.top;
      if (p === activePoint) {
        const { left, right, top, bottom } = p.limits;
        x = Math.max(left, Math.min(x, right));
        y = Math.max(top, Math.min(y, bottom));
      }
      x = x.toFixed(1);
      y = y.toFixed(1);
      if (p.last === x + ',' + y) return;
      p.last = x + ',' + y;
      p.button.style.transform = 'translate3d(' + x + 'px,' + y + 'px,0) translate(-50%,-50%)';
      p.path.setAttribute('d', `M${x} ${y} L${p.elbow} ${p.lineY} H${p.end}`);
    });
    const atRest = reduced.matches || root.classList.contains('motion-paused') || activePoint;
    if (!atRest || (!reduced.matches && performance.now() < settleUntil))
      trackingFrame = requestAnimationFrame(trackDetails);
  }
  const resize = new ResizeObserver(positionDetails);
  resize.observe(rig);
  signal.addEventListener('abort', () => {
    resize.disconnect();
    cancelAnimationFrame(trackingFrame);
    detailPoints.length = 0;
  });
  on(window, 'resize', positionDetails);
  on(compactDetails, 'change', positionDetails);
  on(reduced, 'change', positionDetails);
  document.fonts.ready.then(() => {
    if (!signal.aborted) positionDetails();
  });
  on(document, 'visibilitychange', positionDetails);
  on(document, 'keydown', (event) => {
    if (!panel.open && event.key === 'Escape' && activePoint) {
      const { button } = activePoint;
      setDetailFocus(null);
      button.focus({ preventScroll: true });
    }
  });
  on(
    document,
    'click',
    (e) => {
      if (!activePoint || detailsLayer.contains(e.target)) return;
      setDetailFocus(null);
    },
    { capture: true },
  );

  return {
    updateDetails,
    positionDetails,
    get inspecting() {
      return Boolean(activePoint);
    },
    settle() {
      settleUntil = performance.now() + 450;
      trackDetails();
    },
  };
}
