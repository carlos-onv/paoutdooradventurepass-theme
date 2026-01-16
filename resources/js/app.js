import.meta.glob(["../images/**", "../fonts/**"]);

import { domReady } from './modules/helpers.js';

import './modules/card.js';
import './modules/expand.js';
import './modules/fancybox.js';

domReady(async () => {
  if (document.querySelector('.js-carousel')) {
    await import('./modules/carousel.js');
  }
  if (document.querySelector('.js-sun')) {
    await import('./modules/sun.js');
  }
});
