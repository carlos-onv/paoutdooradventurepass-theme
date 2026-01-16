<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AdminServiceProvider extends ServiceProvider
{
    use \App\Traits\HasStyle;

    private ?array $scheme = null;

    public function register(): void
    {
        add_action('admin_enqueue_scripts', [$this, 'loadAdminScheme']);
        add_action('wp_enqueue_scripts', [$this, 'loadAdminScheme']);
        add_action('admin_head', [$this, 'loadViteHmrClient']);
        add_action('admin_menu', [$this, 'addPatternsLinkToMenu']);

        $this->scheme = config('admin.scheme');
        if ($this->scheme) {
            add_action('admin_init', [$this, 'setColorScheme']);
            add_action('admin_head', [$this, 'fixColorSchemeIcons']);
            add_filter('get_user_option_admin_color', [$this, 'forceColorScheme'], 5, 0);
            add_action('admin_head-profile.php', [$this, 'removeColorSchemePicker']);
            add_action('admin_head-user-edit.php', [$this, 'removeColorSchemePicker']);
        }
    }

    public function loadAdminScheme(): void
    {
        wp_enqueue_style('admin-scheme', $this->asset('admin-scheme'));
    }

    public function addPatternsLinkToMenu(): void
    {
        add_menu_page(
            __('Patterns', 'paoa'),
            __('Patterns', 'paoa'),
            'edit_pages',
            'edit.php?post_type=wp_block',
            '',
            'dashicons-screenoptions',
            56
        );

        add_submenu_page(
            'edit.php?post_type=wp_block',
            __('New Pattern', 'paoa'),
            __('New Pattern', 'paoa'),
            'edit_pages',
            'post-new.php?post_type=wp_block',
        );
    }

    public function setColorScheme(): void
    {
        wp_admin_css_color(
            $this->scheme['key'],
            $this->scheme['name'],
            $this->asset('admin-scheme'),
            $this->scheme['colors'],
            $this->scheme['icons'],
        );
    }

    public function fixColorSchemeIcons(): void
    {
        $iconColor = $this->scheme['icons']['base'] ?? null;

        if (empty($iconColor)) {
            return;
        }

        printf(
            '<style>'
            . '#adminmenu div.wp-menu-image, '
            . '#adminmenu div.wp-menu-image::before { color: %1$s; }'
            . '</style>',
            $iconColor
        );
    }

    public function forceColorScheme(): string
    {
        return $this->scheme['key'];
    }

    public function removeColorSchemePicker(): void
    {
        remove_action('admin_color_scheme_picker', 'admin_color_scheme_picker');
    }
}
