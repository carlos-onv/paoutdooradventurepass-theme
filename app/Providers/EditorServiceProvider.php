<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class EditorServiceProvider extends ServiceProvider
{
    private ?int $currentPostId;

    public function register(): void
    {
        $this->currentPostId = $this->setCurrentPostId();

        add_filter('block_editor_settings_all', [$this, 'loadStyles']);
        add_action('enqueue_block_editor_assets', [$this, 'loadWidgetEditorStyles']);

        add_action('admin_head', [$this, 'loadScripts']);

        add_action('enqueue_block_assets', [$this, 'loadViteHmrClient']);

        add_filter('use_block_editor_for_post_type', [$this, 'maybeDisableEditor'], 10, 2);

        add_filter('wp_insert_post_data', [$this, 'fixTitleEncoding'], 99, 1);

        add_filter('wp_insert_post_data', [$this, 'closeCommentsForNewPages'], 10, 2);

        add_action('admin_init', [$this, 'removePrivacyMessage']);

        // Disable full-site editing support:
        remove_theme_support('block-templates');
    }

    /**
     * Get the current Post ID.
     *
     * Intended for detecting when a single post is being edited.
     * Bulk editing returns an array of post IDs from the querystring, so this
     * will return null in those circumstances to avoid errors.
     */
    public function setCurrentPostId(): ?string
    {
        $id = $_GET['post'] ?? null;

        if (empty($id)) {
            return null;
        }

        if (!is_string($id)) {
            return null;
        }

        return $id;
    }

    /**
     * Inject styles into the block editor.
     */
    public function loadStyles(array $settings): array
    {
        $style = Vite::asset('resources/css/editor.css');

        $settings['styles'][] = [
            'css' => Vite::isRunningHot()
                ? "@import url('{$style}')"
                : Vite::content('resources/css/editor.css'),
        ];

        return $settings;
    }

    /**
     * Load editor styles into widget editor.
     */
    public function loadWidgetEditorStyles(): void
    {
        echo Vite::withEntryPoints([
            'resources/css/editor.css',
        ])->toHtml();
    }

    /**
     * Inject scripts into the block editor.
     */
    public function loadScripts($settings): void
    {
        if (!get_current_screen()?->is_block_editor()) {
            return;
        }

        $dependencies = json_decode(Vite::content('editor.deps.json'));

        foreach ($dependencies as $dependency) {
            if (!wp_script_is($dependency)) {
                wp_enqueue_script($dependency);
            }
        }

        echo Vite::withEntryPoints([
            'resources/js/editor.js',
        ])->toHtml();
    }

    /**
     * Add Vite's HMR client to the block editor.
     */
    public function loadViteHmrClient(): void
    {
        if (!is_admin() || !get_current_screen()?->is_block_editor()) {
            return;
        }

        if (!Vite::isRunningHot()) {
            return;
        }

        $script = sprintf(
            <<<'JS'
            window.__vite_client_url = '%s';

            window.self !== window.top && document.head.appendChild(
                Object.assign(document.createElement('script'), { type: 'module', src: '%s' })
            );
            JS,
            untrailingslashit(Vite::asset('')),
            Vite::asset('@vite/client')
        );

        wp_add_inline_script('wp-blocks', $script);
    }

    /**
     * Disable block editor for certain pages.
     *
     * @link https://www.billerickson.net/disabling-gutenberg-certain-templates/
     * @link https://developer.wordpress.org/reference/functions/use_block_editor_for_post_type/
     */
    public function maybeDisableEditor($status, $post_type): bool
    {
        // Disable editor for the following post IDs:
        if (in_array($this->currentPostId, [])) {
            return false;
        }

        // Disable editor if post type does not have support:
        if (!post_type_supports($post_type, 'editor')) {
            return false;
        }

        // // Disable editor if post type does not have 'show in rest' setting:
        $post_type_object = get_post_type_object($post_type);
        if ($post_type_object && !$post_type_object->show_in_rest) {
            return false;
        }

        // Enable the editor:
        return true;
    }

    /**
     * Fix the ampersand encoding bug in post titles for users without
     * unfiltered_html capability.
     *
     * @link https://wordpress.stackexchange.com/a/198268
     * @link https://core.trac.wordpress.org/ticket/11311
     * @link https://github.com/WordPress/gutenberg/issues/20490
     */
    public function fixTitleEncoding($data): array
    {
        $data['post_title'] = str_replace('&amp;', '&', $data['post_title']);

        return $data;
    }

    /**
     * Disable comments on pages
     *
     * Automatically closes comments for new pages, regardless of the default
     * comment status option in Settings->Discussion.
     *
     * @link https://barn2.com/how-to-disable-comments-by-default-for-new-pages-in-wordpress/
     */
    public function closeCommentsForNewPages($post_data, $post_array): array
    {
        if (
            isset($post_array['post_type']) && ($post_array['post_type'] === 'page') &&
            isset($post_array['ID']) && ($post_array['ID'] === 0) &&
            isset($post_array['post_status']) && ($post_array['post_status'] === 'auto-draft')
        ) {
            $post_data['comment_status'] = 'closed';
        }

        return $post_data;
    }

    /**
     * Remove the non-dismissible "Need help putting together..." message atop
     * the Privacy Policy page in the Editor.
     */
    public function removePrivacyMessage(): void
    {
        remove_action('admin_notices', ['WP_Privacy_Policy_Content', 'notice']);
    }
}
