<?php

namespace App\Blocks;

use App\Fields\Partials\IconSelectField;
use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class Step extends Block
{
    /** @var string $name The block name. */
    public $name = 'Step';

    /** @var string $description The block description. */
    public $description = 'Decorative Step block for the About page.';

    /** @var string $category The block category. */
    public $category = 'page-specific';

    /** @var string $icon The block icon. */
    public $icon = 'editor-ol';

    /** @var array $keywords The block keywords. */
    public $keywords = ['step', 'about'];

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
        'multiple' => true,
        'jsx' => true,
    ];

    public function with(): array
    {
        return [
            'num' => $this->getNum(),
            'allowedBlocks' => $this->getAllowedInnerBlocks(),
            'template' => $this->getBlockTemplate(),
        ];
    }

    public function fields(): array
    {
        $fields = Builder::make('step');

        $fields
            ->addNumber('num', [
                'label' => __('Number', 'paoa'),
                'required' => true,
                'min' => 1,
                'max' => 9,
            ])
        ;

        return $fields->build();
    }

    public function getNum(): ?int
    {
        return get_field('num');
    }

    public function getAllowedInnerBlocks(): array
    {
        return [
            'core/heading',
            'core/paragraph',
        ];
    }

    public function getBlockTemplate(): array
    {
        return [
            ['core/heading', [
                'placeholder' => 'Add a heading...',
            ]],
            ['core/paragraph', [
                'placeholder' => 'Add a paragraph...',
            ]],
        ];
    }
}
