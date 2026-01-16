import domReady from '@wordpress/dom-ready';
import { __ } from '@wordpress/i18n';
import { registerBlockStyle } from '@wordpress/blocks';

const blockSettings = {
  'core/heading': {
    styles: [
      { name: 'fancy', label: __('Fancy', 'paoa') },
      { name: 'italic', label: __('Italic', 'paoa') },
    ],
  },
  'core/list': {
    styles: [
      { name: 'expanded', label: __('Expanded', 'paoa') },
      { name: '2-col', label: __('2 Column', 'paoa') },
      { name: '2-col-expanded', label: __('2 Column Expanded', 'paoa') },
      { name: '3-col', label: __('3 Column', 'paoa') },
      { name: '3-col-expanded', label: __('3 Column Expanded', 'paoa') },
      { name: 'inline', label: __('Inline', 'paoa') },
   ],
  },
  'core/button': {
    styles: [
      { name: 'outline', label: __('Outline', 'paoa') },
    ],
  },
  'core/table': {
    styles: [
      { name: 'ruled', label: __('Ruled', 'paoa') },
    ],
  },
  'core/group': {
    styles: [
      { name: 'flush', label: __('Flush', 'paoa') },
    ],
  },
};

/**
 * Panels to remove
 *
 * @link https://wordpress.stackexchange.com/questions/339436/removing-panels-meta-boxes-in-the-block-editor/339437
 */
const disabledPanels = [
  'discussion-panel', // Discussions
];

domReady(() => {
  Object.entries(blockSettings).forEach(([block, settings]) => {
    settings.styles.forEach(({ name, label }) => {
      registerBlockStyle(block, { name, label });
    });
  });

  disabledPanels.forEach((name) => {
    wp.data.dispatch('core/edit-post').removeEditorPanel(name);
  });
});
