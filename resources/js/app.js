import teamwearHero, { siteNavigation } from './hero';
import designGallery from './design-gallery';

// Livewire owns the Alpine runtime, including initialization after wire:navigate.
document.addEventListener(
  'alpine:init',
  () => {
    window.Alpine.data('siteNavigation', siteNavigation);
    window.Alpine.data('designGallery', designGallery);
    window.Alpine.data('teamwearHero', teamwearHero);
  },
  { once: true },
);
