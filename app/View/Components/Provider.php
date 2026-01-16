<?php

namespace App\View\Components;

use Illuminate\Support\Str;
use Illuminate\View\View;
use Roots\Acorn\View\Component;

class Provider extends Component
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $summary = null,
        public ?string $url = null,
        public ?int $imageId = null,
    ) {
        $this->id = $id ?? $this->getId();
        $this->name = $name ?? $this->getName();
        $this->summary = $summary ?? $this->getSummary();
        $this->url = $url ?? $this->getUrl();
        $this->imageId = $imageId ?? $this->getImageId();
    }

    public function getId(): ?int
    {
        return get_the_id();
    }

    public function getName(): ?string
    {
        return get_the_title($this->id);
    }

    public function getSummary(): ?string
    {
        $excerpt = get_the_excerpt($this->id);

        return Str::limit($excerpt, 80);
    }

    public function getUrl(): ?string
    {
        return get_permalink($this->id);
    }

    public function getImageId(): ?int
    {
        return get_post_thumbnail_id($this->id);
    }

    public function render(): View|string
    {
        return $this->view('components.provider');
    }
}
