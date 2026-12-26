export default function designGallery() {
  const compact = matchMedia('(max-width: 70rem)');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  let timer, touch;
  let direction = 1;

  return {
    visible: false,
    paused: false,
    loop: false,
    page: 0,
    init() {
      this.sync = () => {
        clearInterval(timer);
        if (reduced.matches || !this.visible || this.paused || document.hidden) return;
        if (!compact.matches) {
          this.prepareLoop();
          return;
        }
        // Reverse at either end so the compact layout always slides one pair.
        timer = setInterval(() => {
          if (this.page === 2) direction = -1;
          if (this.page === 0) direction = 1;
          this.page += direction;
        }, 5500);
      };
      this.$watch('visible', this.sync);
      this.$watch('paused', this.sync);
      compact.addEventListener('change', this.sync);
      reduced.addEventListener('change', this.sync);
      document.addEventListener('visibilitychange', this.sync);
    },
    prepareLoop() {
      // Cloning images can start downloads. Only build the desktop loop
      // in view, reusing the copy if Livewire restored it from history.
      if (this.loop) return;
      for (const row of this.$root.querySelectorAll('.design-row')) {
        if (row.children.length > 1) continue;
        const copy = row.firstElementChild.cloneNode(true);
        copy.setAttribute('aria-hidden', 'true');
        row.append(copy);
      }
      this.loop = true;
    },
    destroy() {
      clearInterval(timer);
      compact.removeEventListener('change', this.sync);
      reduced.removeEventListener('change', this.sync);
      document.removeEventListener('visibilitychange', this.sync);
    },
    move(delta) {
      this.paused = true;
      this.page = (this.page + delta + 3) % 3;
    },
    startSwipe(event) {
      touch = event.touches.length === 1 ? event.touches[0] : null;
    },
    endSwipe(event) {
      if (!compact.matches || !touch) return;
      const end = event.changedTouches[0];
      const dx = end.clientX - touch.clientX;
      if (Math.abs(dx) > 36 && Math.abs(dx) > Math.abs(end.clientY - touch.clientY)) {
        this.move(dx < 0 ? 1 : -1);
      }
      touch = null;
    },
  };
}
