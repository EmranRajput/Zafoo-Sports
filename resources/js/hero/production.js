import cutting from '../../hero/videos/cutting.mp4';
import stitching from '../../hero/videos/stitching.mp4';
import qualityCheck from '../../hero/videos/quality-check.mp4';

const sources = { cutting, stitching, 'quality-check': qualityCheck };

// The cards already have static backgrounds. Assign one URL at a time, after
// the opening kit has loaded, so only one decoder needs to play at a time.
export function createProduction({ $, $$, on, signal, reduced }) {
  const strip = $('.production');
  const clips = $$('.production video');
  const connection = navigator.connection;
  if (!clips.length || !('IntersectionObserver' in window) || !clips[0].canPlayType('video/mp4')) {
    return () => {};
  }

  let current = 0;
  let enabled = false;
  let visible = false;
  let ready = false;
  let startup;

  function sync() {
    const clip = clips[current];
    if (!clip || signal.aborted) return;
    if (!ready || !visible || !enabled || reduced.matches || connection?.saveData) {
      clip.pause();
      return;
    }
    if (!clip.paused) return;
    if (!clip.hasAttribute('src')) {
      clip.muted = true;
      clip.src = sources[clip.dataset.clip];
    }
    clip.play().catch((error) => {
      // A pause while buffering is normal. Autoplay restrictions keep the still.
      if (signal.aborted || error.name === 'AbortError') return;
      clip.classList.remove('has-frame');
      if (error.name === 'NotAllowedError') return;
      skipFailed(clip);
    });
  }

  function skipFailed(clip) {
    if (clips[current] !== clip) return;
    clip.classList.remove('has-frame');
    clips.splice(current, 1);
    if (current >= clips.length) current = 0;
    sync();
  }

  const observer = new IntersectionObserver(
    ([entry]) => {
      visible = entry.isIntersecting && entry.intersectionRatio >= 0.2;
      sync();
    },
    { threshold: 0.2 },
  );
  observer.observe(strip);

  for (const clip of clips) {
    on(clip, 'playing', () => clip.classList.add('has-frame'));
    on(clip, 'error', () => skipFailed(clip));
    on(clip, 'ended', () => {
      current = (current + 1) % clips.length;
      sync();
    });
  }
  on(reduced, 'change', sync);
  if (connection?.addEventListener) on(connection, 'change', sync);

  function afterLoad() {
    startup = setTimeout(() => {
      ready = true;
      sync();
    }, 900);
  }
  if (document.readyState === 'complete') afterLoad();
  else on(window, 'load', afterLoad, { once: true });

  signal.addEventListener('abort', () => {
    clearTimeout(startup);
    observer.disconnect();
    // Livewire can cache the DOM for back/forward navigation.
    for (const clip of $$('video', strip)) {
      clip.pause();
      clip.classList.remove('has-frame');
      if (clip.hasAttribute('src')) {
        clip.removeAttribute('src');
        clip.load();
      }
    }
  });

  return (running) => {
    enabled = running;
    sync();
  };
}
