<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class App extends Composer
{
    protected static $views = [
        'layouts.app.header.brand',
        'layouts.app.footer.brand',
    ];

    public function with()
    {
        return [
            'siteName' => $this->getSiteName(),
        ];
    }

    public function getSiteName(): string
    {
        return get_bloginfo('name', 'display');
    }

    public static function getPageTitle(): string
    {
        if (is_home()) {
            return __('Blog', 'paoa');
        }

        if (is_category()) {
            return single_cat_title('', false);
        }

        if (is_archive()) {
            return get_the_archive_title();
        }

        if (is_search()) {
            /* translators: %s is replaced with the search query */
            return sprintf(
                __('Search Results for <strong>%s</strong>', 'paoa'),
                get_search_query()
            );
        }

        return get_the_title();
    }
}
