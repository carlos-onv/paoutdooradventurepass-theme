<?php

namespace App\View\Components;

use Illuminate\View\View;
use Roots\Acorn\View\Component;

class Teaser extends Component
{
    public function __construct(
        public ?int $id = null,
        public ?string $title = null,
        public ?string $excerpt = null,
        public ?string $url = null,
        public ?string $imageId = null,
        public ?string $dateTime = null,
        public ?string $month = null,
        public ?string $day = null,
    ) {
        $this->id = $id ?? $this->getId();
        $this->title = $title ?? $this->getTitle();
        $this->excerpt = $excerpt ?? $this->getExcerpt();
        $this->url = $url ?? $this->getUrl();
        $this->imageId = $imageId ?? $this->getImageId();
        $this->dateTime = $this->getDateTime();
        $this->month = $this->getMonth();
        $this->day = $this->getDay();
    }

    public function getId(): ?int
    {
        return get_the_id();
    }

    public function getTitle(): ?string
    {
        return get_the_title($this->id);
    }

    public function getExcerpt(): ?string
    {
        return get_the_excerpt($this->id);
    }

    public function getUrl(): ?string
    {
        return get_permalink($this->id);
    }

    public function getImageId(): ?string
    {
        return get_post_thumbnail_id($this->id);
    }

    public function getDateTime(): ?string
    {
        return get_post_time('c', true, $this->id);
    }

    public function getMonth(): ?string
    {
        return get_the_date('n', $this->id);
    }

    public function getDay(): ?string
    {
        return get_the_date('j', $this->id);
    }

    public function render(): View|string
    {
        return $this->view('components.teaser');
    }
}
