<?php

namespace App\Blocks;

use App\Fields\Partials\IconSelectField;
use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

use function App\get_relative_attachment_path;

class CuratedCategory extends Block
{
    /** @var string $name The block name. */
    public $name = 'Curated Category';

    /** @var string $description The block description. */
    public $description = 'A robust card for the Curated Categories page.';

    /** @var string $category The block category. */
    public $category = 'page-specific';

    /** @var string $icon The block icon. */
    public $icon = 'portfolio';

    /** @var array $keywords The block keywords. */
    public $keywords = ['category', 'categories', 'curated', 'activities'];

    /** @var array $post_types Which post types this block may be used. */
    public $post_types = ['page'];

    /** @var string $mode The default block mode. */
    public $mode = 'preview';

    /** @var string $align The default block alignment. */
    public $align = '';

    /** @var string $align_text The default block text alignment. */
    public $align_text = '';

    /** @var string $align_content The default block content alignment. */
    public $align_content = '';

    private $term;

    /** @var array $supports The supported block features. */
    public $supports = [
        'align' => false,
        'align_text' => false,
        'align_content' => false,
        'mode' => false,
        'multiple' => true,
        'jsx' => false,
    ];

    public function with(): array
    {
        $this->term = $this->getCategory();

        return [
            'iconPath' => $this->getIconPath(),
            'title' => $this->getTitle(),
            'subtitle' => $this->getSubtitle(),
            'summary' => $this->getSummary(),
            'activities' => $this->getActivities(),
            'url' => $this->getUrl(),
        ];
    }

    public function fields(): array
    {
        $fields = Builder::make('curated_category');

        $fields
            ->addTaxonomy('category', [
                'label' => __('Category', 'paoa'),
                'required' => true,
                'taxonomy' => 'wpsl_store_category',
                'field_type' => 'select',
                'return_format' => 'object',
                'add_term' => false,
            ])
            ->addTaxonomy('activities', [
                'label' => __('Activities', 'paoa'),
                'taxonomy' => 'activity',
                'field_type' => 'multi_select',
                'return_format' => 'object',
                'add_term' => false,
            ])
        ;

        return $fields->build();
    }

    public function getCategory(): ?object
    {
        return get_field('category');
    }

    public function getIconPath(): ?string
    {
        $iconId = get_field('iconId', $this->term);

        if (empty($iconId)) {
            return null;
        }

        return get_relative_attachment_path($iconId);
    }

    public function getTitle(): ?string
    {
        return $this->term->name ?? null;
    }

    public function getSubtitle(): ?string
    {
        return get_field('subtitle', $this->term);
    }

    public function getSummary(): ?string
    {
        return $this->term->description ?? null;
    }

    public function getActivities(): array
    {
        return get_field('activities') ?: [];
    }

    public function getUrl(): ?string
    {
        if (empty($this->term)) {
            return null;
        }

        return get_term_link($this->term);
    }
}
