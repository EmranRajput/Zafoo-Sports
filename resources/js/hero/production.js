import cutting from '../../hero/videos/cutting.mp4';
import stitching from '../../hero/videos/stitching.mp4';
import qualityCheck from '../../hero/videos/quality-check.mp4';

const sources = { cutting, stitching, 'quality-check': qualityCheck };

// Only the visible production step needs a video decoder. The stills are
// also the fallback when motion, data usage or autoplay is restricted.
export function createProduction({ $, $$, on, signal, reduced }) {
  const strip = $('.production');
  const clips = $$('.production video');
  const connection = navigator.connection;
  if (!clips.length || !('IntersectionObserver' in window) || !clips[0].canPlayType('video/mp4')) {
    return { firstFrame: Promise.resolve(), setRunning() {} };
  }

  let current = 0;
  let enabled = false;
  let visible;
  let markReady;
  const firstFrame = new Promise(resolve => { markReady = resolve; }).then(clip => {
    // 'playing' can fire while the first frame is still fully transparent.
    if (clip) return Promise.allSettled(clip.getAnimations().map(animation => animation.finished));
  });

  function sync() {
    const clip = clips[current];
    if (signal.aborted) return;
    // Wait for the observer's initial measurement before choosing a fallback.
    if (visible === undefined) return;
    if (!clip || !visible || !enabled || reduced.matches || connection?.saveData) {
      clip?.pause();
      markReady();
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
      if (error.name === 'NotAllowedError') markReady();
      else skipFailed(clip);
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
    on(clip, 'playing', () => {
      clip.classList.add('has-frame');
      markReady(clip);
    });
    on(clip, 'error', () => skipFailed(clip));
    on(clip, 'ended', () => {
      current = (current + 1) % clips.length;
      sync();
    });
  }
  on(reduced, 'change', sync);
  if (connection?.addEventListener) on(connection, 'change', sync);

  signal.addEventListener('abort', () => {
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

  return {
    firstFrame,
    setRunning(running) {
      enabled = running;
      sync();
    },
  };
}
