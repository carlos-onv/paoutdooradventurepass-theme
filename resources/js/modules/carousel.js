import { Carousel } from "@fancyapps/ui/dist/carousel/";
import { Arrows } from "@fancyapps/ui/dist/carousel/carousel.arrows.js";
import { Autoscroll } from "@fancyapps/ui/dist/carousel/carousel.autoscroll.js";

const container = document.querySelector('.js-carousel');
const options = {
  slidesPerPage : 1,
  Autoscroll: {
    speed : 6,
    speedOnHover: 2,
  },
};

Carousel(container, options, {
  Arrows,
  Autoscroll,
}).init();
