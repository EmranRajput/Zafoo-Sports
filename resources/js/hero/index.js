import { createGarments } from './garments';
import { createDetails } from './details';
import { createDialogs } from './dialogs';
import { createProduction } from './production';

// Use the same boundary for the floating chat link and the homepage carousel.
function observeHero(root, onChange) {
  root.classList.remove('viewer-away');
  if (!('IntersectionObserver' in window)) return;

  const observer = new IntersectionObserver(
    ([entry]) => {
      root.classList.toggle('viewer-away', !entry.isIntersecting);
      onChange?.(entry.isIntersecting);
    },
    { rootMargin: '-1px 0px 0px' },
  );
  observer.observe(root.querySelector('#home'));
  return observer;
}

export function siteNavigation(onChange = () => {}) {
  let heroObserver;
  return {
    mobileOpen: false,
    catalogOpen: false,
    init() {
      heroObserver = observeHero(this.$root);
    },
    destroy() {
      heroObserver?.disconnect();
    },
    toggleMenu() {
      this.mobileOpen = !this.mobileOpen;
      this.catalogOpen = false;
      onChange();
    },
    toggleCatalog() {
      this.catalogOpen = !this.catalogOpen;
      onChange();
    },
  };
}

export default function teamwearHero(items) {
  let carousel;
  return {
    ...siteNavigation(() => carousel.updateClock()),
    init() {
      carousel = mount(this.$root, items, this);
    },
    destroy() {
      carousel?.destroy();
    },
  };
}

function mount(root, items, component) {
  const controller = new AbortController();
  const { signal } = controller;
  const on = (target, name, handler, options = {}) =>
    target.addEventListener(name, handler, { ...options, signal });
  const $ = (selector, scope = root) => scope.querySelector(selector);
  const $$ = (selector, scope = root) => Array.from(scope.querySelectorAll(selector));
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const smallScreen = matchMedia('(max-width:840px)');
  const mainstage = $('.mainstage'),
    rig = $('.display-rig'),
    stage = $('.product-stage'),
    tilt = $('.tilt'),
    panel = $('#panel');
  const menu = $('#catalog'),
    trigger = $('#catalogTrigger');
  const thumbnails = $('#thumbnails'),
    holder = $('#product'),
    turn = $('#turnKit');
  const cycle = $('#cycle');
  const samples = $$('.sample', thumbnails);
  const context = { root, items, $, $$, reduced, on, signal, panel, stopForChoice };
  const production = createProduction(context);
  const detailsLayer = $('#kitDetails');
  detailsLayer.hidden = true;
  const garments = createGarments(context);
  const { selection, item, current, makeKit, makePart, reveal } = garments;
  const details = createDetails({ ...context, untilt });
  const dialogs = createDialogs({
    ...context,
    smallScreen,
    updateClock,
    chooseKit,
    focusViewer,
    positionDetails: details.positionDetails,
    garments,
  });
  const AUTO_MS = 8800;
  let rotating = !reduced.matches,
    interval = null,
    pointerOnKit = false,
    activeKit = null;

  function closeMenus() {
    if (!component.mobileOpen && !component.catalogOpen) return;
    component.mobileOpen = false;
    component.catalogOpen = false;
    updateClock();
  }

  function updateClock() {
    const obscured =
      panel.open ||
      document.hidden ||
      component.mobileOpen ||
      component.catalogOpen ||
      root.classList.contains('viewer-away');
    production.setRunning(!obscured && !root.classList.contains('motion-paused'));
    if (interval) {
      if (obscured || pointerOnKit || detailsLayer.hidden) interval.pause();
      else if (interval.playState === 'paused') interval.play();
    }
  }
  function schedule() {
    if (interval) {
      interval.onfinish = null;
      interval.cancel();
      interval = null;
    }
    cycle.classList.toggle('stopped', !rotating);
    const action = rotating ? 'Pause slideshow' : 'Play slideshow';
    cycle.setAttribute('aria-label', action);
    cycle.title = action;
    $('.icon use', cycle).setAttribute('href', rotating ? '#pause' : '#play');
    $('#announcement').setAttribute('aria-live', rotating ? 'off' : 'polite');
    if (!rotating) return updateClock();
    const progress = $('.progress circle', samples[selection.index]);
    interval = progress.animate([{ strokeDashoffset: 100 }, { strokeDashoffset: 0 }], { duration: AUTO_MS });
    interval.onfinish = () => {
      if (!signal.aborted && rotating) applyActive(selection.index + 1);
    };
    updateClock();
  }
  function setRotating(on) {
    rotating = on;
    schedule();
  }
  function stopForChoice() {
    if (rotating) setRotating(false);
  }

  on(cycle, 'click', () => {
    root.classList.toggle('motion-paused', rotating);
    setRotating(!rotating);
    details.settle();
  });
  on(document, 'visibilitychange', updateClock);
  const observer = observeHero(root, visible => {
    updateClock();
    if (visible) details.positionDetails();
  });
  signal.addEventListener('abort', () => observer?.disconnect());
  on(rig, 'pointerenter', (e) => {
    if (e.pointerType === 'mouse') {
      pointerOnKit = true;
      updateClock();
    }
  });
  on(rig, 'pointerleave', () => {
    pointerOnKit = false;
    updateClock();
  });
  on(reduced, 'change', () => {
    if (reduced.matches) {
      stopForChoice();
      untilt();
      holder.getAnimations({ subtree: true }).forEach((a) => a.cancel());
      applyActive(selection.index, 1, false);
    }
  });

  function nextView(view) {
    const angles = Object.keys(item().views);
    return angles[(angles.indexOf(view) + 1) % angles.length];
  }

  function enablePart(part, kind) {
    const button = document.createElement('button');
    const name = item().pieces.split(' and ')[kind === 'upper' ? 0 : 1];
    button.type = 'button';
    button.className = 'turn-piece';
    button.dataset.piece = kind;
    button.setAttribute('aria-label', `Show ${nextView(part.dataset.view)} of ${name}`);
    $('.drift', part).append(button);
    return button;
  }

  function updateViewControls() {
    const { upper, lower } = current();
    const { index } = selection;
    const together = upper === lower;
    activeKit.dataset.view = together ? upper : 'mixed';
    turn.dataset.view = together ? nextView(upper) : 'front';
    $('span', turn).textContent = 'View ' + turn.dataset.view;
    const angle = together ? upper + ' view' : `top ${upper}, bottoms ${lower}`;
    $('#announcement').textContent = `${item().name}, ${angle}, ${index + 1} of ${items.length}`;
  }

  function turnPiece(button) {
    const kind = button.dataset.piece;
    const views = current();
    const restoreFocus = button.matches(':focus-visible');
    stopForChoice();
    views[kind] = nextView(views[kind]);
    const part = makePart(selection.index, kind, views[kind]);
    const control = enablePart(part, kind);
    // Keep the other piece mounted so its floating animation and hotspot never restart.
    button.closest('.part').replaceWith(part);
    reveal(part, 1, true);
    updateViewControls();
    details.updateDetails(activeKit, true, true);
    if (restoreFocus) control.focus({ preventScroll: true });
  }

  function applyActive(i, dir = 1, animate = true, turning = false) {
    selection.index = (i + items.length) % items.length;
    const index = selection.index,
      views = current();
    mainstage.style.setProperty('--kit-light', item().light);
    stage.setAttribute('aria-label', `${item().name}. ${item().desc}`);
    // Keep the preloaded images on first paint. A Livewire history snapshot
    // may contain controls or a kit in mid-turn, so rebuild those as usual.
    const old = activeKit;
    const initial = !old && holder.querySelector('.kit:only-child[data-view="front"] .fabric img')
      && !holder.querySelector('.turn-piece');
    const next = initial ? holder.firstElementChild : makeKit(index, views.upper, views.lower);
    next.removeAttribute('aria-hidden');
    enablePart($('.upper', next), 'upper');
    enablePart($('.lower', next), 'lower');
    activeKit = next;
    if (!initial) holder.replaceChildren(next);
    if (animate && !reduced.matches) {
      if (old) {
        old.inert = true;
        holder.prepend(old);
        const exit = turning
          ? 'perspective(850px) rotateY(-68deg) scale(.95)'
          : `translate3d(${dir * -20}%,0,0) rotate(${dir * -6}deg) scale(.90)`;
        old.animate(
          [
            { opacity: 1, transform: 'none' },
            { opacity: 0, transform: exit },
          ],
          { duration: turning ? 190 : 235, easing: 'ease-in', fill: 'forwards' },
        ).onfinish = () => old.remove();
      }
      reveal(next, dir, turning);
    }
    details.updateDetails(next, animate, turning);
    samples.forEach((el, j) => el.setAttribute('aria-pressed', String(index === j)));
    updateViewControls();
    schedule();
  }
  function chooseKit(i, dir = 1) {
    stopForChoice();
    applyActive(i, dir);
  }

  function focusViewer() {
    samples[selection.index].focus({ preventScroll: true });
    const showcase = $('.showcase');
    const fits = showcase.offsetHeight <= window.innerHeight;
    const target = fits ? showcase : $('.product-area');
    target.scrollIntoView({
      block: fits ? 'start' : 'center',
      behavior: reduced.matches ? 'instant' : 'smooth',
    });
  }

  on(turn, 'click', () => {
    stopForChoice();
    current().upper = current().lower = turn.dataset.view;
    applyActive(selection.index, 1, true, true);
  });
  on(document, 'click', (event) => {
    if (!root.contains(event.target)) {
      closeMenus();
      return;
    }
    const control = event.target.closest('button,a');
    if (control?.tagName === 'A' && (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey))
      return;
    if (!event.target.closest('.category-menu') && component.catalogOpen) {
      component.catalogOpen = false;
      updateClock();
    }
    if (!event.target.closest('header') && !panel.open) closeMenus();

    if (!control) return;
    if (control.hasAttribute('data-piece') && activeKit.contains(control)) {
      turnPiece(control);
      return;
    }
    if (control.hasAttribute('data-product')) {
      const i = Number(control.dataset.product);
      chooseKit(i, i < selection.index ? -1 : 1);
      if (menu.contains(control)) (smallScreen.matches ? $('.menu-toggle') : trigger).focus();
      if (control.closest('#portfolio, .site-footer')) focusViewer();
      closeMenus();
    }
    if (control.dataset.step) {
      const step = Number(control.dataset.step);
      chooseKit(selection.index + step, step);
    }
    const action = control.dataset.action;
    if (!action) return;
    event.preventDefault();
    closeMenus();
    if (action === 'home') {
      chooseKit(0);
      window.scrollTo({ top: 0, behavior: reduced.matches ? 'instant' : 'smooth' });
      return;
    }
    dialogs.openPage(action, control);
  });
  on(document, 'keydown', (e) => {
    if (
      panel.open ||
      e.altKey ||
      e.ctrlKey ||
      e.metaKey ||
      e.target.closest('input,textarea,select,[contenteditable]')
    )
      return;
    if (e.target === document.body ? root.classList.contains('viewer-away') : !e.target.closest('.showcase'))
      return;
    if (e.key === 'Tab') stopForChoice();
    if (e.key === 'Escape') {
      if (component.mobileOpen) $('.menu-toggle').focus();
      else if (component.catalogOpen) trigger.focus();
      closeMenus();
    }
    if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
      if (component.catalogOpen || component.mobileOpen) return;
      e.preventDefault();
      const dir = e.key === 'ArrowRight' ? 1 : -1;
      chooseKit(selection.index + dir, dir);
      if (thumbnails.contains(e.target)) $('.sample[aria-pressed=true]').focus();
    }
  });
  on(smallScreen, 'change', closeMenus);
  on(document, 'focusin', (e) => {
    if (!e.target.closest('header') && !panel.open) closeMenus();
  });

  on(rig, 'pointermove', (e) => {
    if (
      reduced.matches ||
      details.inspecting ||
      e.target.closest('.spot') ||
      e.pointerType === 'touch' ||
      root.classList.contains('motion-paused')
    )
      return;
    const r = stage.getBoundingClientRect();
    tilt.style.setProperty('--ty', ((e.clientX - r.x) / r.width - 0.5) * 15 + 'deg');
    tilt.style.setProperty('--tx', (0.5 - (e.clientY - r.y) / r.height) * 12 + 'deg');
  });
  function untilt() {
    tilt.style.removeProperty('--ty');
    tilt.style.removeProperty('--tx');
  }
  on(rig, 'pointerleave', untilt);
  let swipeOrigin,
    swiped = false;
  on(stage, 'pointerdown', (e) => {
    if (!e.isPrimary || e.button !== 0) return;
    swiped = false;
    swipeOrigin = [e.clientX, e.clientY];
    // Retain the actual button as the click target while tracking swipes beyond its edges.
    e.target.setPointerCapture(e.pointerId);
  });
  on(stage, 'pointercancel', () => (swipeOrigin = null));
  // Claim only horizontal drags. A native fling can swallow the next tap after a swipe.
  on(
    stage,
    'touchmove',
    (event) => {
      if (!swipeOrigin || !event.cancelable || event.touches.length !== 1) return;
      const touch = event.touches[0];
      const dx = Math.abs(touch.clientX - swipeOrigin[0]);
      const dy = Math.abs(touch.clientY - swipeOrigin[1]);
      if (dx > 5 && dx > dy * 1.25) event.preventDefault();
    },
    { passive: false },
  );
  on(stage, 'pointerup', (e) => {
    if (!swipeOrigin || !e.isPrimary) return;
    const dx = e.clientX - swipeOrigin[0],
      dy = e.clientY - swipeOrigin[1];
    if (Math.abs(dx) > 36 && Math.abs(dx) > Math.abs(dy) * 1.25) {
      swiped = true;
      chooseKit(selection.index - Math.sign(dx), -Math.sign(dx));
      untilt();
    }
    swipeOrigin = null;
  });
  on(stage, 'click', (e) => {
    if (swiped && e.detail > 0) {
      e.stopPropagation();
      swiped = false;
    }
  });

  // Livewire may restore a DOM snapshot that was captured mid-transition.
  if (panel.open) panel.removeAttribute('open');
  $('#panelBody').replaceChildren();
  root.classList.remove('motion-paused');
  untilt();
  applyActive(0, 1, false);

  // Present the current kit only after its images and the first production
  // frame are ready. A stalled connection must not lock the controls.
  const openingImages = $$('.fabric img', activeKit).map(img => img.decode());
  const mediaTimeout = setTimeout(revealDetails, 8000);
  function revealDetails() {
    clearTimeout(mediaTimeout);
    if (signal.aborted || !detailsLayer.hidden) return;
    detailsLayer.hidden = false;
    details.positionDetails();
    updateClock();
  }
  Promise.allSettled([production.firstFrame, ...openingImages]).then(() => {
    if (!signal.aborted) requestAnimationFrame(revealDetails);
  });

  function destroy() {
    if (signal.aborted) return;
    clearTimeout(mediaTimeout);
    controller.abort();
    if (interval) {
      interval.onfinish = null;
      interval.cancel();
    }
    root.getAnimations({ subtree: true }).forEach((animation) => animation.cancel());
  }
  on(document, 'livewire:navigating', destroy);
  return { updateClock, destroy };
}
