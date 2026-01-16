<?php

namespace App\Providers\Plugins;

use Illuminate\Support\ServiceProvider;

class GravityFormsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Jump to form in body after submission:
        add_filter('gform_confirmation_anchor', '__return_true');

        add_filter('gform_image_sizes', [$this, 'setImageSizes']);
    }

    /**
     * Set / Remove Gravity Forms image sizes.
     *
     * Gravity Forms 2.9 introduced an Image Choice field, and the plugin
     * creates new image sizes for WordPress, 'image-choice-[sm|md|lg]'.
     * This increases the work image handling needs to do. This filter removes
     * those keys, or changes them if we actually use the Image Choice field.
     */
    public function setImageSizes(array $sizes): array
    {
        // Remove existing keys:
        $keysToRemove = [
            'image-choice-sm',
            'image-choice-md',
            'image-choice-lg',
        ];
        $sizes = array_diff_key($sizes, array_flip($keysToRemove));

        // Set new keys (match 'medium' in Settings > Media):
        $sizes = [
            'image-choice-sm' => [
                'width'  => 300,
                'height' => 300,
                'crop'   => false,
            ],
        ];

        return $sizes;
    }
}
