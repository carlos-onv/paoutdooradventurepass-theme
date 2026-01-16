<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use function App\{ellipsify, get_excerpt};

class ExcerptServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        add_filter('get_the_excerpt', [$this,'getExcerpt'], 10, 2);

        add_filter('excerpt_length', [$this,'getExcerptLengthInWords']);

        // Remove WP's excerpt filters that format, restrict length, etc:
        remove_filter('get_the_excerpt', 'wp_trim_excerpt');
    }

    /**
     * Apply our own formatting to the_excerpt() and get_the_excerpt()
     *
     * @uses get_excerpt() helper.
     */
    public function getExcerpt($excerpt, $post): string
    {
        $id = ($post) ? $post->ID : get_the_ID();
        $raw_excerpt = $excerpt;

        if ($excerpt == '') {
            $excerpt_word_count = 75;
            $excerpt_length = apply_filters('excerpt_length', $excerpt_word_count);
            $excerpt = get_excerpt($excerpt_length, $id);
        } else {
            $excerpt = ellipsify($excerpt);
        }

        return apply_filters('sage/get_the_excerpt', $excerpt, $raw_excerpt);
    }

    public function getExcerptLengthInWords($word_limit): int
    {
        return 55;
    }
}
