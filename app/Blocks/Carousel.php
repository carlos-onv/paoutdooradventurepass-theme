<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class Carousel extends Block
{
    /** @var string $name The block name. */
    public $name = 'Carousel';

    /** @var string $description The block description. */
    public $description = 'A slideshow of images for the homepage.';

    /** @var string $category The block category. */
    public $category = 'homepage';

    /** @var string $icon The block icon. */
    public $icon = 'slides';

    /** @var array $keywords The block keywords. */
    public $keywords = [];

    /** @var array $post_types Which post types this block may be used. */
    public $post_types = [
        'page',
    ];

    /** @var string $mode The default block mode. */
    public $mode = 'preview';

    /** @var string $align The default block alignment. */
    public $align = '';

    /** @var string $align_text The default block text alignment. */
    public $align_text = '';

    /** @var string $align_content The default block content alignment. */
    public $align_content = '';

    /** @var array $supports The supported block features. */
    public $supports = [
        'align' => true,
        'align_text' => false,
        'align_content' => false,
        'mode' => false,
        'multiple' => false,
        'jsx' => false,
    ];

    public function with(): array
    {
        return [
            'images' => $this->getImages(),
        ];
    }

    public function fields(): array
    {
        $fields = Builder::make('carousel');

        $fields
            ->addGallery('images', [
                'label' => __('Images', 'paoa'),
                'required' => true,
                'return_format' => 'array',
                'min' => 5,
                'max' => 10,
                'mime_types' => 'jpg,jpeg,webp,avif',
            ])
        ;

        return $fields->build();
    }

    public function getImages(): array
    {
        return get_field('images') ?: [];
    }
}
