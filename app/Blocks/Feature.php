<?php

namespace App\Blocks;

use App\Fields\Partials\IconPartial;
use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

use function App\get_relative_attachment_path;

class Feature extends Block
{
    /** @var string $name The block name. */
    public $name = 'Feature';

    /** @var string $description The block description. */
    public $description = 'Lorem ipsum...';

    /** @var string $category The block category. */
    public $category = 'homepage';

    /** @var string $icon The block icon. */
    public $icon = 'cover-image';

    /** @var array $keywords The block keywords. */
    public $keywords = ['feature'];

    /** @var array $post_types Which post types this block may be used. */
    public $post_types = [];

    /** @var array $parent Which blocks this block may be inserted into. */
    public $parent = ['core/group'];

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
        'align' => false,
        'align_text' => false,
        'align_content' => false,
        'mode' => false,
        'multiple' => true,
    ];

    public function with(): array
    {
        return [
            'iconPath' => $this->getIconPath(),
            'title' => $this->getTitle(),
            'summary' => $this->getSummary(),
            'url' => $this->getUrl(),
        ];
    }

    public function fields(): array
    {
        $fields = Builder::make('feature');

        $fields
            ->addPartial(IconPartial::class)
            ->modifyField('iconId', [
                'required' => true,
            ])
            ->addText('title', [
                'label' => __('Title', 'paoa'),
                'required' => true,
            ])
            ->addTextarea('summary', [
                'label' => __('Summary', 'paoa'),
                'rows' => 4,
            ])
            ->addLink('link', [
                'label' => __('Link', 'paoa'),
                'return_format' => 'array',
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

    public function getTitle(): ?string
    {
        return get_field('title');
    }

    public function getSummary(): ?string
    {
        return get_field('summary');
    }

    public function getLink(): array|string
    {
        return get_field('link');
    }

    public function getUrl(): ?string
    {
        return $this->getLink()['url'] ?? null;
    }

    public function getLabel(): ?string
    {
        return $this->getLink()['label'] ?? null;
    }
}
