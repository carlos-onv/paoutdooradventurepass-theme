import debounce from 'debounce';
import { isBreakpoint } from './helpers.js';

/**
 * Bind expandable elements
 */
(function () {
  const containerClass = 'js-expand';
  const triggerClass   = 'js-expand__trigger';
  const panelClass     = 'js-expand__panel';
  const expandedClass  = 'is-expanded';

  const desktop = 'md';
  const triggers = document.querySelectorAll(`.${triggerClass}`);
  const focus = { 'on': 0, 'off': -1 };

  /**
   * Toggle expanded/collapsed state. Expects to be bound to an event listener.
   *
   * @param {object} event
   */
  const toggleExpanded = function(event) {
    const container = event.currentTarget.closest(`.${containerClass}`);

    // Toggle the expanded class:
    container.classList.toggle(expandedClass);

    // Toggle the aria-expanded attribute to reflect the component's state:
    event.currentTarget.setAttribute('aria-expanded', isExpanded(container));

    // Toggle whether child elements are focusable (via keyboard):
    toggleFocusableElements(container);

    // Disable default behavior, when the trigger is a link:
    event.preventDefault();
  };

  /**
   * Toggle whether elements within the container are focusable.
   *
   * When the container is expanded, allow the user to tab through its elements.
   * When the container is collapsed, skip past all elements inside the panel.
   */
  const toggleFocusableElements = function(container) {
    const panel = container.querySelector(`.${panelClass}`);
    let elements;
    let tabindex;

    if (!panel) {
      return;
    }

    elements = panel.querySelectorAll('a, input, button');
    tabindex = isExpanded(container) ? focus.on : focus.off;

    // Switch between expandable and expanded at breakpoint:
    if (container.dataset.bp) {
      // At the breakpoint...
      if (isBreakpoint(container.dataset.bp)) {
        // All panel links are focusable:
        tabindex = focus.on;
        // Panel is visible:
        panel.setAttribute('aria-hidden', false);
      } else {
        // Below breakpoint, restore original behavior:
        panel.setAttribute('aria-hidden', !isExpanded(container));
      }
    }

    if (elements.length > 0) {
      elements.forEach(function(element) {
        element.setAttribute('tabindex', tabindex);
      });
    }
  };

  /**
   * Close an expandable container.
   *
   * @param {object} container
   */
  const close = function(container) {
    const trigger = container.querySelector(triggerClass);

    container.classList.remove(expandedClass);
    if (trigger) {
      trigger.setAttribute('aria-expanded', false);
    }
    toggleFocusableElements(container);
  };

  /**
   * Close all containers.
   */
  const closeAll = function() {
    document.querySelectorAll(`.${containerClass}`).forEach(function(container) {
      close(container);
    });
  };

  /**
   * Refocus the container's trigger (ie, on close)
   *
   * @param {object} container
   */
  const refocusTrigger = function(container) {
    container.querySelector(`.${triggerClass}`).focus();
  };

  /**
   * Is this container expanded?
   */
  const isExpanded = function(container) {
    return container.classList.contains(expandedClass);
  };

  /**
   * Bind triggers:
   */
  triggers.forEach(function(trigger) {
    const container = trigger.closest(`.${containerClass}`);

    // Toggle focusables on first run:
    toggleFocusableElements(container);

    // Expand container when trigger is hit:
    trigger.addEventListener('click', toggleExpanded, false);

    // If design changes per breakpoint, re-initialize on resize:
    window.addEventListener('resize', debounce(function() {
      // Toggle focusables again:
      toggleFocusableElements(container);

      // Toggle focusable trigger (enable for mobile, disable for desktop):
      trigger.setAttribute('tabindex', isBreakpoint(desktop) ? focus.off : focus.on);
    }));
  });

  /**
   * Bind the keyboard:
   */
  window.addEventListener('keyup', function(event) {
    let container;

    if (event.key === 'Escape') {
      // If the user's focus is on an element inside an expandable container...
      container = document.activeElement.closest(`.${containerClass}`);
      if (container !== null) {
        // collapse the panel, re-focus the trigger, and reset its child elements:
        close(container);
        refocusTrigger(container);
      } else {
        // otherwise, close all panels:
        closeAll();
      }
    }
  });
})();
