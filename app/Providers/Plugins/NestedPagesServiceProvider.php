<?php

namespace App\Providers\Plugins;

use Illuminate\Support\ServiceProvider;

class NestedPagesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        add_filter('nestedpages_sortview_text', [$this, 'changeMenuText'], 10, 2);
    }

    /**
     * Change text of menu item to 'Sort [PostTypes]'.
     */
    public function changeMenuText(string $label, object $postType): string
    {
        return __(sprintf('Sort %s', $postType->label ?? 'View'), 'paoa');
    }
}
