<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class Hero extends Block
{
    /** @var string $name The block name. */
    public $name = 'Hero';

    /** @var string $description The block description. */
    public $description = 'Lorem ipsum...';

    /** @var string $category The block category. */
    public $category = 'homepage';

    /** @var string $icon The block icon. */
    public $icon = 'cover-image';

    /** @var array $keywords The block keywords. */
    public $keywords = ['hero'];

    /** @var array $post_types Which post types this block may be used. */
    public $post_types = [
        'page',
    ];

    /** @var string $mode The default block mode. */
    public $mode = 'preview';

    /** @var string $align The default block alignment. */
    public $align = 'wide';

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
        'jsx' => true,
    ];

    public function with(): array
    {
        return [
            'image' => $this->getImage(),
            'summary' => $this->getSummary(),
            'link' => $this->getLink(),
        ];
    }

    public function fields(): array
    {
        $fields = Builder::make('hero');

        $fields
            ->addImage('image', [
                'label' => __('Background Image', 'paoa'),
                'required' => true,
                'preview_size' => 'medium',
            ])
            ->addTextarea('summary', [
                'label' => __('Summary', 'paoa'),
                'required' => true,
                'rows' => 4,
            ])
            ->addLink('link', [
                'label' => __('Link', 'paoa'),
            ])
        ;

        return $fields->build();
    }

    public function getImage(): ?array
    {
        return get_field('image') ?: null;
    }

    public function getSummary(): ?string
    {
        return get_field('summary');
    }

    public function getLink(): ?array
    {
        return get_field('link');
    }
}
