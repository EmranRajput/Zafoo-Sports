import { Alpine, Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm';
import teamwearHero, { siteNavigation } from './hero';
import designGallery from './design-gallery';
import productViewer from './product-viewer';

// Keep the runtime in the versioned Vite bundle, off the PHP request path.
Alpine.data('siteNavigation', siteNavigation);
Alpine.data('designGallery', designGallery);
Alpine.data('productViewer', productViewer);
Alpine.data('teamwearHero', teamwearHero);
Livewire.start();
