/**
 * Bind card elements / clicking
 *
 * @link https://inclusive-components.design/cards/
 */
(function () {

  const cards = document.querySelectorAll('.js-card');
  Array.prototype.forEach.call(cards, card => {
      let down, up, link = card.querySelector('a.js-card__link');

      if (!link) {
        return;
      }

      card.style.cursor = 'pointer';
      card.onmousedown = () => down = +new Date();
      card.onmouseup = () => {
          up = +new Date();
          if ((up - down) < 200) {
              link.click();
          }
      };
  });

})();
