<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class BlocksServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        add_filter('block_categories_all', [$this, 'registerBlockCategories'], 10, 2);

        add_action('init', [$this, 'removeCoreBlockPatterns']);
        add_filter('should_load_remote_block_patterns', '__return_false');

        add_filter('register_block_type_args', [$this, 'limitHeadingLevels'], 10, 2);

        add_filter('acf/blocks/wrap_frontend_innerblocks', [$this, 'wrapAcfInnerBlocks'], 10, 2);

        add_filter('render_block', [$this, 'removeAlignClass'], 10, 1);
    }

    public function registerBlockCategories($categories, $post): array
    {
        return array_merge(
            $categories,
            [
                [
                    'slug' => 'homepage',
                    'title' => __('Homepage', 'paoa'),
                ],
                [
                    'slug' => 'page-specific',
                    'title' => __('Page Specific', 'paoa'),
                ],
            ],
        );
    }

    /**
     * Prevent Core Patterns from showing up in the block search/filter panel.
     *
     * @link https://github.com/WordPress/gutenberg/issues/51370#issue-1749623646
     */
    public function removeCoreBlockPatterns(): void
    {
        $patterns = \WP_Block_Patterns_Registry::get_instance()->get_all_registered();

        if (!empty($patterns)) {
            foreach ($patterns as $pattern) {
                unregister_block_pattern($pattern['name']);
            }
            remove_theme_support('core-block-patterns');
        }
    }

    /**
     * Limit heading levels for the Heading Block
     *
     * Allows us to prevent H1 tags (and others) from being used in the editor.
     */
    public function limitHeadingLevels(array $args, string $block_type): array
    {
        if ($block_type !== 'core/heading') {
            return $args;
        }

        $args['attributes']['levelOptions']['default'] = [2, 3, 4, 5, 6];

        return $args;
    }

    /**
     * Remove .acf-inner-blocks-container wrapper except for certain blocks.
     */
    public function wrapAcfInnerBlocks(bool $wrap, string $blockName): bool
    {
        if ($blockName == 'acf/cards') {
            return true;
        }

        return false;
    }

    /**
     * Remove .align class from being output by blocks.
     */
    public function removeAlignClass(string $blockContent): string
    {
        if (!preg_match('/class="([^"]+)"/', $blockContent, $matches)) {
            return $blockContent;
        }

        $originalClasses = explode(' ', $matches[1]);

        $filteredClasses = array_filter($originalClasses, function ($className) {
            return $className !== 'align';
        });

        $newClassAttr = 'class="' . implode(' ', $filteredClasses) . '"';
        $blockContent = str_replace($matches[0], $newClassAttr, $blockContent);

        return $blockContent;
    }
}
