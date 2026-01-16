<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AssetsServiceProvider extends ServiceProvider
{
    use \App\Traits\HasStyle;

    public function register(): void
    {
        add_action('wp_head', [$this, 'loadSiteIcon']);
        add_action('admin_head', [$this, 'loadSiteIcon']);

        add_filter('theme_file_path', [$this, 'useGeneratedThemeJson'], 10, 2);
        add_filter('wp_theme_json_data_default', [$this, 'replaceThemeJson'], 100);

        add_action('wp_head', [$this, 'preloadStylesheets']);
        add_action('wp_head', [$this, 'preloadFonts']);

        add_filter('script_loader_src', [$this, 'removeVersion'], 15, 1);
        add_filter('style_loader_src', [$this, 'removeVersion'], 15, 1);
        add_action('wp_enqueue_scripts', [$this, 'removeInjectedStyles']);
        add_action('wp_enqueue_scripts', [$this, 'removeBlockStyles'], 100);
        add_action('wp_footer', [$this, 'removeCoreBlockSupports']);

        // Remove injected global styles since WP 6.9:
        add_filter('should_load_separate_core_block_assets', '__return_false', 100);

        // Remove default duotones:
        remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');
    }

    /**
     * Load Favicon into <head>.
     *
     * Follow steps below to generate 5 image files and manifest. Place files in
     * web root; no need to regenerate with theme assets.
     *
     * @link https://evilmartians.com/chronicles/how-to-favicon-in-2021-six-files-that-fit-most-needs
     */
    public function loadSiteIcon(): void
    {
        $iconPath = parse_url(home_url('/'), PHP_URL_PATH);
        $iconPath = rtrim($iconPath, '/');
        echo "\n" . sprintf(
            implode("\n", [
                '<link rel="icon" href="%1$s/favicon.ico" sizes="32x32">',
                '<link rel="icon" href="%1$s/favicon.svg" type="image/svg+xml">',
                '<link rel="apple-touch-icon" href="%1$s/apple-touch-icon.png">',
                '<link rel="manifest" href="%1$s/favicon.webmanifest">',
            ]),
            $iconPath
        ) . "\n";
    }

    /**
     * Use the generated theme.json file.
     */
    public function useGeneratedThemeJson(string $path, string $file): string
    {
        return $file === 'theme.json'
            ? public_path('build/assets/theme.json')
            : $path;
    }

    /**
     * Remove default theme.json styles and use custom theme.json file path.
     *
     * @link https://developer.wordpress.org/block-editor/reference-guides/filters/global-styles-filters/
     */
    public function replaceThemeJson(\WP_Theme_JSON_Data $themeJson): \WP_Theme_JSON_Data
    {
        $themeJsonFile = public_path('/build/theme.json');
        if (!file_exists($themeJsonFile)) {
            return $themeJson;
        }

        $decodedData = wp_json_file_decode($themeJsonFile, ['associative' => true]);
        if (!is_array($decodedData) || empty($decodedData)) {
            return $themeJson;
        }

        return new \WP_Theme_JSON_Data($decodedData, 'default');
    }

    public function preloadStylesheets(): void
    {
        $stylesheets = [
            'app.css',
        ];
        foreach ($stylesheets as $file) {
            if (!file_exists(asset($file)->path())) {
                continue;
            }
            printf('<link rel="preload" href="%s" as="style">', asset($file));
        }
    }

    public function preloadFonts(): void
    {
        $fontSet = [
            'woff' => [
                'monorale-400',
                'monorale-400i',
                'monorale-700',
                'monorale-700i',
            ],
            'woff2' => [
                'lulo-700',
            ],
        ];
        foreach ($fontSet as $type => $fonts) {
            foreach ($fonts as $font) {
                $fontFile = Vite::asset('resources/fonts/' . $font . '.' . $type);
                printf(
                    '<link rel="preload" href="%1$s" as="font" type="font/%2$s" crossorigin>',
                    esc_url($fontFile),
                    $type
                );
            }
        }
    }

    /**
     * Remove `ver` query variable from enqueued asset URLs.
     */
    public function removeVersion(string $url): string
    {
        return $url ? esc_url(remove_query_arg('ver', $url)) : false;
    }

    /**
     * Remove injected styles.
     */
    public function removeInjectedStyles(): void
    {
        wp_dequeue_style('global-styles');
        wp_dequeue_style('classic-theme-styles');
    }

    /**
     * Remove block styles from loading on the front-end.
     *
     * @link https://digwp.com/2021/09/disable-gutenberg-styles-frontend/
     */
    public function removeBlockStyles(): void
    {
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
        wp_dequeue_style('block-style-variation-styles');
    }

    /**
     * Remove inline style tag injected by WordPress causing invalid HTML error.
     *
     * @link https://wordpress.org/support/topic/core-block-supports-inline-css/#post-16235888
     */
    public function removeCoreBlockSupports(): void
    {
        wp_dequeue_style('core-block-supports');
    }
}
