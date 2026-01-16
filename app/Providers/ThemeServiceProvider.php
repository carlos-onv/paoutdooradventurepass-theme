<?php

namespace App\Providers;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\{Blade, Config};
use Roots\Acorn\Sage\SageServiceProvider;

class ThemeServiceProvider extends SageServiceProvider
{
    public function register(): void
    {
        parent::register();

        /**
         * Register theme support and navigation menus from the theme config.
         */
        add_action('after_setup_theme', function (): void {
            Collection::make(config('theme.support'))
                ->map(fn ($params, $feature) => is_array($params) ? [$feature, $params] : [$params])
                ->each(fn ($params) => add_theme_support(...$params));

            Collection::make(config('theme.remove'))
                ->map(fn ($entry) => is_string($entry) ? [$entry] : $entry)
                ->each(fn ($params) => remove_theme_support(...$params));

            register_nav_menus(config('theme.menus'));

            Collection::make(config('theme.image_sizes'))
                ->each(fn ($params, $name) => add_image_size($name, ...$params));
        }, 20);

        /**
         * Register sidebars from the theme config.
         *
         * @return void
         */
        add_action('widgets_init', function (): void {
            Collection::make(config('theme.sidebar.register'))
                ->map(fn ($instance) => register_sidebar(
                    array_merge(config('theme.sidebar.config'), $instance)
                ));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        parent::boot();

        $this->createUrls();

        $this->createDirectives();
    }

    /**
     * Set up urls as config values.
     */
    public function createUrls(): void
    {
        Config::set('url.home', home_url('/'));
        Config::set('url.blog', get_permalink(get_option('page_for_posts')));
    }

    /**
     * Provision custom blade directives.
     */
    public function createDirectives(): void
    {
        /**
         * Create @link_pages() Blade directive
         */
        Blade::directive('link_pages', function (): string {
            return "<?php wp_link_pages(); ?>";
        });
    }
}
