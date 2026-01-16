 function animateOnScroll() {
  const container = document.querySelector('.js-sun__container');
  const box = document.querySelector('.js-sun');

  function update() {
    const rect = container.getBoundingClientRect();
    const windowHeight = window.innerHeight;
    const boxHeight = box.offsetHeight;

    const bottomOffset = rect.bottom;

    const start = windowHeight * .75;
    const end = windowHeight;

    let progress = (end - bottomOffset) / (end - start);
    progress = Math.min(Math.max(progress, 0), 1);

    const translateY = boxHeight / -3.5 * progress;
    box.style.transform = `translate(-50%, ${translateY}px)`;

    requestAnimationFrame(update);
  }

  requestAnimationFrame(update);
}

animateOnScroll();
