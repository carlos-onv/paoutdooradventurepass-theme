<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

use function App\get_relative_attachment_path;

class PageActivities extends Composer
{
    protected static $views = [
        'page-activities',
    ];

    public function with(): array
    {
        return [
            'activities' => $this->getActivities(),
        ];
    }

    public function getActivities(): ?array
    {
        $activities = [];

        $terms = get_terms('activity');

        if (empty($terms)) {
            return $activities;
        }

        foreach ($terms as $term) {
            $activities[] = [
                'iconPath' => $this->getIconPath($term),
                'name' => $term->name,
                'description' => $term->description,
                'url' => get_term_link($term),
            ];
        }

        return $activities;
    }

    private function getIconPath(object $term): ?string
    {
        $iconId = get_field('iconId', $term);

        if (empty($iconId)) {
            return null;
        }

        return get_relative_attachment_path($iconId);
    }
}
