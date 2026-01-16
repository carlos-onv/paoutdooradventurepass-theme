<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class Perks extends Block
{
    /** @var string $name The block name. */
    public $name = 'Perks';

    /** @var string $description The block description. */
    public $description = 'Perks followed by a call to action.';

    /** @var string $category The block category. */
    public $category = 'homepage';

    /** @var string $icon The block icon. */
    public $icon = 'info';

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

    public $apiVersion = 3;
    public $blockVersion = 3;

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
            'perks' => $this->getPerks(),
        ];
    }

    public function fields(): array
    {
        $fields = Builder::make('perks');

        $fields
            ->addRepeater('perks', [
                'label' => __('Perks', 'paoa'),
                'required' => true,
                'collapsed' => 'title',
                'min' => 3,
                'max' => 5,
                'layout' => 'block',
                'button_label' => __('Add Perk', 'paoa'),
            ])
                ->addImage('image', [
                    'label' => __('Image', 'paoa'),
                    'required' => true,
                    'mime_types' => 'jpg,jpeg,webp,avif',
                ])
                ->addText('title', [
                    'label' => __('Title', 'paoa'),
                    'required' => true,
                ])
                ->addWysiwyg('summary', [
                    'label' => __('Summary', 'paoa'),
                    'tabs' => 'visual',
                    'toolbar' => 'very_simple_with_links',
                    'media_upload' => false,
                ])
            ->endRepeater()
        ;

        return $fields->build();
    }

    public function getPerks(): ?array
    {
        return get_field('perks') ?: [];
    }
}
