<?php

namespace App\Blocks;

use App\Fields\Partials\IconPartial;
use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

use function App\get_relative_attachment_path;

class Eyebrow extends Block
{
    /** @var string $name The block name. */
    public $name = 'Eyebrow';

    /** @var string $description The block description. */
    public $description = 'Icon and Page Title atop Cover blocks.';

    /** @var string $category The block category. */
    public $category = 'page-specific';

    /** @var string $icon The block icon. */
    public $icon = 'arrow-up-alt2';

    /** @var array $keywords The block keywords. */
    public $keywords = ['eyebrow', 'icon', 'heading', 'title', 'cover'];

    /** @var array $post_types Which post types this block may be used. */
    public $post_types = [
        'page',
    ];

    /** @var array $parent Which blocks this block may be inserted into. */
    public $parent = ['core/cover'];

    /** @var string $mode The default block mode. */
    public $mode = 'preview';

    /** @var array $supports The supported block features. */
    public $supports = [
        'align' => false,
        'align_text' => false,
        'align_content' => false,
        'mode' => false,
        'multiple' => false,
        'jsx' => false,
    ];

    public function with(): array
    {
        return [
            'iconPath' => $this->getIconPath(),
            'pageTitle' => $this->getPageTitle(),
        ];
    }

    public function fields(): array
    {
        $fields = Builder::make('eyebrow');

        $fields
            ->addPartial(IconPartial::class)
            ->modifyField('iconId', [
                'required' => true,
            ])
        ;

        return $fields->build();
    }

    public function getIconPath(): ?string
    {
        $iconId = get_field('iconId');

        if (empty($iconId)) {
            return null;
        }

        return get_relative_attachment_path($iconId);
    }

    public function getPageTitle(): string
    {
        return get_the_title();
    }
}
