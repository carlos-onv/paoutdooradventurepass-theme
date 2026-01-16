<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class Adventures extends Block
{
    /** @var string $name The block name. */
    public $name = 'Adventures';

    /** @var string $description The block description. */
    public $description = 'Map of Pennsylvania with a link to the Choose page.';

    /** @var string $category The block category. */
    public $category = 'homepage';

    /** @var string $icon The block icon. */
    public $icon = 'carrot';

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
        return [];
    }

    public function fields(): array
    {
        return [];
    }
}
