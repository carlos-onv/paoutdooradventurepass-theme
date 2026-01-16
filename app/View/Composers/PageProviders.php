<?php

namespace App\View\Composers;

use Illuminate\Support\Str;
use Roots\Acorn\View\Composer;

use function App\get_relative_attachment_path;

class PageProviders extends Composer
{
    protected static $views = [
        'page-providers',
    ];

    public function with(): array
    {
        return [
            'providers' => $this->getProviders(),
        ];
    }

    public function getProviders(): ?array
    {
        $query = new \WP_Query([
            'post_type' => 'wpsl_stores',
            'posts_per_page' => -1,
        ]);

        if (!$query->have_posts()) {
            return null;
        }

        $items = [];

        while ($query->have_posts()) {
            $query->the_post();

            $id = get_the_id();
            $name = get_the_title($id);
            $summary = get_the_excerpt($id);
            $url = get_permalink($id);
            $imageId = get_post_thumbnail_id($id);

            $summary = Str::limit($summary, 80);

            $items[$id] = compact([
                'name',
                'summary',
                'url',
                'imageId',
            ]);
        }

        wp_reset_postdata();

        return $items;
    }
}
