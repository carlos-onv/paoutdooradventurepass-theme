<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin Color Scheme
    |--------------------------------------------------------------------------
    | These values must be hex for the icon color override to work.
    |
    | 1. Get values from admin-scheme.css.
    |
    | 2. If using Tailwind v4, find the corresponding color token value from v3:
    |    https://v3.tailwindcss.com/docs/customizing-colors#default-color-palette
    |
    | 3. If using custom oklch values, convert to hex: https://oklch.com/
    |--------------------------------------------------------------------------
    */

    'scheme' => [
        'key' => 'paoa-theme',
        'name' => 'paoa',
        'colors' => [
        ],
        'icons' => [
            // These are needed to override some plugins' menu icons:
            'base'    => '#99c9f2', // --menu-icon (--icon-color)
            'focus'   => '#ffbb25', // --menu-highlight-icon (--text-color) L+20%
            'current' => '#004282', // --menu-current-icon (--text-color)
        ],
    ],

];
