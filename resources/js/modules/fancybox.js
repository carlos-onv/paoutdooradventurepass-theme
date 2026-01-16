import { Fancybox } from "@fancyapps/ui";

/**
 * Bind Fancybox.
 */
(function () {
  const imageSelectors = [
    'a[href$=".jpg"]',
    'a[href$=".jpeg"]',
    'a[href$=".png"]',
    'a[href$=".gif"]',
    'a[href$=".webp"]',
    'a[href$=".avif"]',
  ];

  const gallerySelectors = imageSelectors.map(i => '.wp-block-gallery ' + i);

  /**
   * Bind single images:
   */
  Fancybox.bind(imageSelectors.join(', '), {
    // options...
  });

  /**
   * Bind galleries:
   */
  Fancybox.bind(gallerySelectors.join(', '), {
    groupAll: true,
    // Set caption:
    caption: (fancybox, slide) => {
      const figcaption = slide.triggerEl?.closest('figure').querySelector('figcaption');
      return figcaption ? figcaption.innerHTML : slide.caption || '';
    },
  });

})();
