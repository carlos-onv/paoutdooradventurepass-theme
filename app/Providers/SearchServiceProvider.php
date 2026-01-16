<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class SearchServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        add_filter('pre_get_posts', [$this, 'excludePagesFromSearch']);

        add_filter('pre_get_posts', [$this, 'setResultsPerPage']);
    }

    public function excludePagesFromSearch(object $query): object
    {
        if (is_admin()) {
            return $query;
        }

        if (!$query->is_search()) {
            return $query;
        }

        $query->set('post__not_in', [
            get_option('page_on_front'),
            get_option('page_for_posts'),
        ]);

        return $query;
    }

    public function setResultsPerPage(object $query): object
    {
        if (is_admin()) {
            return $query;
        }

        if (!$query->is_search()) {
            return $query;
        }

        $query->set('posts_per_page', 20);

        return $query;
    }
}
