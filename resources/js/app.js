import teamwearHero from './hero';

// Livewire owns the Alpine runtime, including initialization after wire:navigate.
document.addEventListener(
  'alpine:init',
  () => {
    window.Alpine.data('teamwearHero', teamwearHero);
  },
  { once: true },
);
