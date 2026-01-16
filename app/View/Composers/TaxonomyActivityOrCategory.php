<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class TaxonomyActivityOrCategory extends Composer
{
    protected static $views = [
        'taxonomy-activity',
        'taxonomy-wpsl_store_category',
    ];

    public function with(): array
    {
        return [
            'description' => $this->getDescription(),
        ];
    }

    public function getDescription(): string
    {
        return term_description();
    }
}
