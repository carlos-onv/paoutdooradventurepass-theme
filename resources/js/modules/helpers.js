/**
 * Helpers
 */

/**
 * Waits for the DOM to be ready before executing the provided callback.
 *
 * @param {function} onReady - A callback to execute when the DOM is ready.
 */
export function domReady(onReady) {
  window.requestAnimationFrame(async function check() {
    if (document.body) {
      await onReady();
    } else {
      window.requestAnimationFrame(check);
    }
  });
}

/**
 * Check if screen width matches a named breakpoint.
 *
 * @param  {string} bp breakpoint name (e.g. 'medium')
 * @return {boolean}
 */
export function isBreakpoint(bp) {
  const breakpoint = {
    md: 768,
  };
  var hasProperty = Object.prototype.hasOwnProperty.call(breakpoint, bp);
  var width = (hasProperty) ? breakpoint[bp] : 0;
  var trueWidth = window.innerWidth;

  return (trueWidth >= width);
}
