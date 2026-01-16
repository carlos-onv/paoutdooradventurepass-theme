<?php

namespace App\Traits;

trait IsMenu
{
    public function filterPublished(array $items): array
    {
        return array_filter($items, function ($e) {
            return get_post_status($e->objectId) == 'publish';
        });
    }

    private function fixSlugs(array $nav): ?array
    {
        if (empty($nav)) {
            return null;
        }

        $ancestors = get_post_ancestors(get_the_id());

        foreach ($nav as $item) {
            $item->slug = get_post_field('post_name', $item->objectId);
            if (empty($item->activeAncestor)) {
                $item->activeAncestor = in_array($item->objectId, $ancestors);
            }
        }

        return $nav;
    }

    private function fixAncestors(array $nav): array
    {
        foreach ($nav as $id => $item) {
            if (str_contains($item->classes, 'current_page_parent')) {
                $nav[$id]->activeAncestor = true;
            }
        }

        return $nav;
    }
}
