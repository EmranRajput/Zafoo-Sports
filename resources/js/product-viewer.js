import { createGarments } from './hero/garments';
import { features } from './hero/details';

const clamp = (value, limit) => Math.max(-limit, Math.min(limit, value));

export default function productViewer(design) {
  const angles = ['front', 'side', 'back'].filter(key => key in design.views);
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const garments = design.fit && createGarments({
    items: [design],
    $: (selector, root) => root.querySelector(selector),
    $$: (selector, root) => root.querySelectorAll(selector),
    reduced,
  });
  let stroke, observer;
  let x = 0, y = 0;

  return {
    name: design.name,
    angle: 'front',
    zoom: 1,
    points: [],
    active: '',
    get photo() {
      return design.views[this.angle];
    },
    get illustrated() {
      return !garments || (this.angle === 'side' && Boolean(design.illustratedSide));
    },
    init() {
      this.$nextTick(() => {
        if (!this.$root.isConnected) return;
        this.turn('front', false);
        observer = new ResizeObserver(() => {
          this.reset();
          this.locatePoints();
        });
        observer.observe(this.$refs.canvas);
      });
    },
    destroy() {
      observer?.disconnect();
    },
    turn(angle, animate = true) {
      this.$refs.art.getAnimations().forEach(animation => animation.cancel());
      this.$root.closest('dialog')?.scrollTo({ top: 0, behavior: 'instant' });
      this.angle = angle;
      this.reset();
      if (garments) {
        const kit = garments.makeKit(0, angle);
        this.$refs.art.replaceChildren(kit);
      }
      this.locatePoints();
      if (animate && !reduced.matches) {
        this.$refs.art.animate(
          [{ transform: 'perspective(750px) rotateY(35deg)', opacity: 0.25 }, { transform: 'none', opacity: 1 }],
          { duration: 270, easing: 'ease-out' },
        );
      }
    },
    step(direction) {
      this.turn(angles[(angles.indexOf(this.angle) + direction + angles.length) % angles.length]);
    },
    locatePoints() {
      if (!garments) {
        this.points = design.points[this.angle].map(([left, top, title, line]) => ({ left, top, title, line }));
        return;
      }
      // Measure inside each rotated piece, then place keyboard-accessible buttons outside the artwork.
      const canvas = this.$refs.canvas.getBoundingClientRect();
      if (!canvas.width) return;
      const parts = this.$refs.art.querySelectorAll('.drift');
      this.points = features[design.fit][this.angle].map((point, index) => {
        const pin = document.createElement('span');
        pin.style.cssText = 'position:absolute;left:' + point.x + '%;top:' + point.y + '%';
        parts[index].append(pin);
        const { left, top } = pin.getBoundingClientRect();
        pin.remove();
        return {
          ...point,
          left: 100 * (left - canvas.left) / canvas.width,
          top: 100 * (top - canvas.top) / canvas.height,
        };
      });
    },
    move(dx, dy) {
      const canvas = this.$refs.canvas;
      x = clamp(dx, canvas.offsetWidth * (this.zoom - 1) / 2);
      y = clamp(dy, canvas.offsetHeight * (this.zoom - 1) / 2);
      canvas.style.transform = 'translate(' + x + 'px,' + y + 'px) scale(' + this.zoom + ')';
    },
    reset() {
      this.zoom = 1;
      this.active = '';
      this.move(0, 0);
    },
    scale(value) {
      const next = Math.max(1, Math.min(value, 4));
      if (next === 1) return this.reset();
      const ratio = next / this.zoom;
      this.zoom = next;
      this.move(x * ratio, y * ratio);
    },
    inspect(point) {
      this.$root.closest('dialog')?.scrollTo({ top: 0, behavior: 'instant' });
      if (this.active === point.title) return this.reset();
      this.active = point.title;
      this.zoom = 2.5;
      const canvas = this.$refs.canvas;
      this.move((0.5 - point.left / 100) * canvas.offsetWidth * this.zoom,
                (0.5 - point.top / 100) * canvas.offsetHeight * this.zoom);
    },
    press(event) {
      if (!event.isPrimary || event.button !== 0 || event.target.closest('button')) return;
      this.$refs.stage.setPointerCapture(event.pointerId);
      stroke = { id: event.pointerId, startX: event.clientX, startY: event.clientY, x, y };
    },
    drag(event) {
      if (stroke?.id !== event.pointerId || this.zoom === 1) return;
      this.move(stroke.x + event.clientX - stroke.startX, stroke.y + event.clientY - stroke.startY);
    },
    cancelDrag() {
      stroke = null;
    },
    release(event) {
      if (stroke?.id !== event.pointerId) return;
      const dx = event.clientX - stroke.startX, dy = event.clientY - stroke.startY;
      stroke = null;
      if (Math.hypot(dx, dy) < 7) {
        if (this.zoom > 1) return this.reset();
        const rect = this.$refs.canvas.getBoundingClientRect();
        this.zoom = 2;
        this.move((rect.left + rect.width / 2 - event.clientX) * this.zoom,
                  (rect.top + rect.height / 2 - event.clientY) * this.zoom);
      } else if (this.zoom === 1 && Math.abs(dx) > 32 && Math.abs(dx) > Math.abs(dy)) {
        this.step(dx < 0 ? 1 : -1);
      }
    },
    key(event) {
      const { key } = event;
      if (key === '+' || key === '=') this.scale(this.zoom + 0.5);
      else if (key === '-') this.scale(this.zoom - 0.5);
      else if (key === '0') this.reset();
      else if (key === 'ArrowRight' || key === 'ArrowLeft') {
        const direction = key === 'ArrowRight' ? 1 : -1;
        if (this.zoom === 1) this.step(direction);
        else this.move(x - direction * 45, y);
      } else if (this.zoom > 1 && (key === 'ArrowUp' || key === 'ArrowDown')) {
        this.move(x, y + (key === 'ArrowUp' ? 45 : -45));
      } else return;
      event.preventDefault();
    },
    requestQuote(dispatch) {
      this.$root.closest('dialog')?.close();
      dispatch('design-selected', this.name);
    },
  };
}
