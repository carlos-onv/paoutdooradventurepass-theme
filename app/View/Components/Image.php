<?php

namespace App\View\Components;

use Roots\Acorn\View\Component;

class Image extends Component
{
    private array|false $image = false;

    public function __construct(
        public ?int $id = null,
        public ?string $src = null,
        public ?int $width = null,
        public ?int $height = null,
        public ?int $focusPointY = null,
        public ?string $size = 'thumbnail',
        public string|false $srcset = false,
        public string|false $sizes = false,
        public string $loading = 'lazy',
        public string $alt = '',
    ) {
        $this->id = $id;
        $this->src = $src;
        $this->width = $width;
        $this->height = $height;
        $this->focusPointY = $focusPointY;
        $this->srcset = $srcset;
        $this->sizes = $sizes;
        $this->loading = $loading;
        $this->alt = $alt;

        if (empty($id) && empty($src)) {
            wp_die(__('Image component must have an id or src', 'paoa'));
        }

        if (!empty($id)) {
            $this->image = $this->getImage();
            $this->src = $this->getSrc();
            $this->width = $width ?? $this->getWidthInPixels();
            $this->height = $height ?? $this->getHeightInPixels();
            $this->focusPointY = $focusPointY ?? $this->getFocusPointY();
            $this->srcset = $this->getSrcset();
            $this->sizes = $this->getSizes();
            $this->alt = $alt ?: $this->getAlt();
        }
    }

    public function getImage(): array|false
    {
        return wp_get_attachment_image_src($this->id, $this->size);
    }

    public function getSrc(): ?string
    {
        return $this->image[0] ?? null;
    }

    public function getWidthInPixels(): ?int
    {
        return $this->image[1] ?? null;
    }

    public function getHeightInPixels(): ?int
    {
        return $this->image[2] ?? null;
    }

    public function getFocusPointY(): ?int
    {
        return get_field('focusPointY', $this->id) ?? null;
    }

    public function getSrcset(): string|false
    {
        return wp_get_attachment_image_srcset($this->id, $this->size);
    }

    public function getSizes(): string|false
    {
        return wp_get_attachment_image_sizes($this->id, $this->size);
    }

    public function getAlt(): string
    {
        return get_post_meta($this->id, '_wp_attachment_image_alt', true) ?? '';
    }

    public function render()
    {
        return $this->view('components.image');
    }
}
