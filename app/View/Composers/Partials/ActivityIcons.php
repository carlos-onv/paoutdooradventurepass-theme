<?php

namespace App\View\Composers\Partials;

use Roots\Acorn\View\Composer;

use function App\get_relative_attachment_path;

class ActivityIcons extends Composer
{
    protected static $views = [
        'partials.activity-icons',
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

        $terms = get_the_terms(get_the_id(), 'activity');

        if (empty($terms)) {
            return $activities;
        }

        foreach ($terms as $term) {
            $activities[] = [
                'path' => $this->getIconPath($term),
                'title' => $term->name,
                'slug' => $term->slug,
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
