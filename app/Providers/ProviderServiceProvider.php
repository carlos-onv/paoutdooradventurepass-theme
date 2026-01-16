<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ProviderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        add_filter('wpsl_post_type_labels', [$this, 'changePostTypeLabels']);
        add_filter('wpsl_store_category_args', [$this, 'changeCategoryArgs']);

        add_filter('wpsl_dropdown_category_args', [$this, 'useActivityInDropdown']);
        add_filter('wpsl_sql', [$this, 'useActivityInSql']);

        add_filter('wpsl_js_settings', [$this, 'hideStartMarker']);

        add_filter('wpsl_listing_template', [$this, 'changeListingTemplate']);

        add_filter('register_post_type_args', [$this, 'registerBlockTemplate'], 10, 2);

        // Prevent map and address from being added to single content:
        add_filter('wpsl_skip_cpt_template', '__return_true');

        // Use html drop-downs:
        add_filter('wpsl_enable_styled_dropdowns', '__return_false');

        add_filter('pre_get_posts', [$this, 'removePaginationForTaxonomies']);
    }

    public function registerBlockTemplate($args, $post_type)
    {
        if ($post_type != 'wpsl_stores') {
            return $args;
        }

        $args['template'] = [
            ['core/paragraph', [
                'placeholder' => 'Describe the experience...',
            ]],

            ['core/heading', [
                'level' => 2,
                'content' => "What's Included With Your Pass",
            ]],
            ['core/paragraph', [
                'placeholder' => 'Describe what a passholder gets...',
            ]],

            ['core/heading', [
                'level' => 2,
                'content' => "Plan Your Visit",
            ]],
            ['core/list', [], [
                ['core/list-item', [
                    'placeholder' => 'Add a fact, one per list item...',
                ]],
            ]],
        ];

        return $args;
    }

    public function changePostTypeLabels($labels): array
    {
        return array_merge($labels, [
            'name'               => __('Providers', 'paoa'),
            'all_items'          => __('All Providers', 'paoa'),
            'singular_name'      => __('Provider', 'paoa'),
            'add_new'            => __('Add New', 'paoa'),
            'add_new_item'       => __('Add New Provider', 'paoa'),
            'edit_item'          => __('Edit Provider', 'paoa'),
            'new_item'           => __('New Provider', 'paoa'),
            'view_item'          => __('View Providers', 'paoa'),
            'search_items'       => __('Search Providers', 'paoa'),
            'not_found'          => __('No Providers found', 'paoa'),
            'not_found_in_trash' => __('No Providers found in trash', 'paoa'),
        ]);
    }

    public function changeCategoryArgs($args): array
    {
        $args['labels'] = array_merge($args['labels'], [
            'name'              => __('Categories', 'paoa'),
            'singular_name'     => __('Category', 'paoa'),
            'search_items'      => __('Search Categories', 'paoa'),
            'all_items'         => __('All Categories', 'paoa'),
            'parent_item'       => __('Parent Category', 'paoa'),
            'parent_item_colon' => __('Parent Category:', 'paoa'),
            'edit_item'         => __('Edit Category', 'paoa'),
            'update_item'       => __('Update Category', 'paoa'),
            'add_new_item'      => __('Add New Category', 'paoa'),
            'new_item_name'     => __('New Category Name', 'paoa'),
            'menu_name'         => __('Categories', 'paoa'),
        ]);

        return $args;
    }

    public function useActivityInDropdown($args)
    {
        $args['taxonomy'] = 'activity';

        return $args;
    }

    public function useActivityInSql($sql)
    {
        return str_replace('wpsl_store_category', 'activity', $sql);
    }

    public function hideStartMarker($settings)
    {
        $settings['startMarker'] = '';

        return $settings;
    }

    public function changeListingTemplate()
    {
        global $wpsl, $wpsl_settings;

        $listing_template = '<li data-store-id="<%= id %>">' . "\r\n";
        $listing_template .= "\t" . '<div class="wpsl-store-location">' . "\r\n";
        $listing_template .= "\t\t" . '<p>' . "\r\n";
        $listing_template .= "\t\t\t" . wpsl_store_header_template('listing') . "\r\n";
        $listing_template .= "\t\t\t" . '<span class="wpsl-street"><%= address %></span>' . "\r\n";
        $listing_template .= "\t\t\t" . '<% if ( address2 ) { %>' . "\r\n";
        $listing_template .= "\t\t\t" . '<span class="wpsl-street"><%= address2 %></span>' . "\r\n";
        $listing_template .= "\t\t\t" . '<% } %>' . "\r\n";
        $listing_template .= "\t\t\t" . '<span>' . wpsl_address_format_placeholders() . '</span>' . "\r\n";
        $listing_template .= "\t\t" . '</p>' . "\r\n";
        $listing_template .= "\t" . '</div>' . "\r\n";
        $listing_template .= '</li>';

        return $listing_template;
    }

    /**
     * Remove Pagination for Provider Category and Activity archive views.
     */
    public function removePaginationForTaxonomies($query): void
    {
        if (is_admin()) {
            return;
        }

        if (!$query->is_main_query()) {
            return;
        }

        if (!is_tax(['activity', 'wpsl_store_category'])) {
            return;
        }

        $query->set('posts_per_page', -1);
    }
}
