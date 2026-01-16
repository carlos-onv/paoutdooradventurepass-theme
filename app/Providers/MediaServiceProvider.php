<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use function App\is_local_or_dev;

class MediaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Files:
        add_action('template_redirect', [$this, 'redirectAttachments']);

        // Images:
        add_action('init', [$this, 'setDefaultLink']);
        add_filter('max_srcset_image_width', [$this, 'setMaxSrcsetWidth']);
        add_filter('jpeg_quality', [$this, 'setJpegQuality']);
        add_filter('wp_editor_set_quality', 10, 2, [$this, 'setAvifQuality']);
        add_filter('wp_content_img_tag', [$this, 'removeAutoSize']);
        add_filter('wp_image_editors', [$this, 'useGDLibrary']);
        add_filter('image_editor_output_format', [$this, 'convertJpegToAvif']);
    }

    /**
     * Redirect attachment pages to the attachment file.
     */
    public function redirectAttachments(): void
    {
        if (is_attachment()) {
            wp_redirect(wp_get_attachment_url(), 301);
        }
    }

    /**
     * Set default image link to 'none'.
     */
    public function setDefaultLink(): void
    {
        if (get_option('image_default_link_type') != 'none') {
            update_option('image_default_link_type', 'none');
        }
    }

    /**
     * Allow large images in srcset image width.
     */
    public function setMaxSrcsetWidth($default): int
    {
        return config('media.max_image_srcset_width') ?? $default;
    }

    /**
     * Set WordPress JPEG compression level.
     */
    public function setJpegQuality($default): int
    {
        return config('media.jpeg_quality') ?? $default;
    }

    /**
     * Set AVIF compression level.
     */
    public function setAvifQuality($default, $mime_type): int
    {
        if ('image/avif' === $mime_type) {
            return config('media.avif_quality') ?? $default;
        }

        return $default;
    }

    /**
     * Output AVIFs for uploaded JPEGs
     */
    public function convertJpegToAvif($formats): array
    {
        $formats['image/jpeg'] = 'image/avif';

        return $formats;
    }

    /**
     * Fixes image stretching for lazy-loaded images introduced in WP 6.7
     *
     * @link https://core.trac.wordpress.org/ticket/61847#comment:23
     */
    public static function removeAutoSize(string $image): string
    {
        return str_replace(' sizes="auto, ', ' sizes="', $image);
    }

    /**
     * Use the GD image library instead of ImageMagick.
     *
     * @link https://www.wpbeginner.com/wp-tutorials/how-to-fix-post-processing-of-image-failed-error-in-wordpress/
     */
    public function useGDLibrary(array $editors): array
    {
        if (!is_local_or_dev()) {
            return $editors;
        }

        $gd_editor = 'WP_Image_Editor_GD';
        $editors = array_diff($editors, [$gd_editor]);
        array_unshift($editors, $gd_editor);

        return $editors;
    }
}
