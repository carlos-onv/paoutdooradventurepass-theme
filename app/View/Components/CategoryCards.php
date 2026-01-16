<?php

namespace App\View\Components;

use Roots\Acorn\View\Component;

class CategoryCards extends Component
{
    public ?array $categories;

    public function __construct()
    {
        $this->categories = $this->getCategories();
    }

    public function getCategories(): array
    {
        $categories = [];

        $terms = get_terms([
            'taxonomy' => 'wpsl_store_category',
            'hide_empty' => false,
        ]);

        foreach ($terms as $term) {
            $categories[] = [
                'name' => $term->name,
                'description' => get_field('subtitle', $term),
                'url' => get_term_link($term),
            ];
        }

        // Append the 'all' link:
        if (!empty($categories)) {
            $categories[] = [
                'name' => __('View All Activities', 'paoa'),
                'description' => __('See everything', 'paoa'),
                'url' => '/activities/',
            ];
        }

        return $categories;
    }

    public function render()
    {
        return $this->view('components.category-cards');
    }
}
