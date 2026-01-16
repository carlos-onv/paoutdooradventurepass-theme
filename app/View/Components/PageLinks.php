<?php

namespace App\View\Components;

use Illuminate\View\View;
use Roots\Acorn\View\Component;

class PageLinks extends Component
{
    public bool $sameCategory;
    public ?object $prevPost;
    public ?object $nextPost;

    public function __construct(
        $sameCategory = false
    ) {
        $this->sameCategory = $sameCategory;
        $this->prevPost = $this->getAdjacentPost(isPrev: true);
        $this->nextPost = $this->getAdjacentPost(isPrev: false);
    }

    private function getAdjacentPost(bool $isPrev): ?object
    {
        $adjacentPost = get_adjacent_post($this->sameCategory, '', $isPrev);

        if (!$adjacentPost) {
            return null;
        }

        return (object) [
            'id' => $adjacentPost,
            'title' => get_the_title($adjacentPost),
            'url' => get_permalink($adjacentPost),
        ];
    }

    public function render(): View|string
    {
        return $this->view('components.page-links');
    }
}
