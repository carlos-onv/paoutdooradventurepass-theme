<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use function App\display;

class TemplateServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        add_filter('body_class', [$this, 'addBodyClasses']);

        // Remove "Archives:" from all archive page titles:
        add_filter('get_the_archive_title_prefix', '__return_false');

        $this->templateConditionals();
    }

    public function addBodyClasses(array $classes): array
    {
        if (display('sidebar')) {
            $classes[] = 't-sidebar';
        }

        // Add page slug if it doesn't exist:
        if (
            is_single() ||
            is_page() && !is_front_page()
        ) {
            if (!in_array(basename(get_permalink()), $classes)) {
                $classes[] = 'slug-' . basename(get_permalink());
            }
        }

        return array_filter($classes);
    }

    public function templateConditionals(): void
    {
        /**
         * Where to display the masthead.
         */
        add_filter('sage/display_masthead', function ($display): bool {
            static $display;

            isset($display) || $display = !in_array(true, [
                // The masthead will NOT be displayed if any of the following return true
                is_front_page(),
                has_block('core/cover'),
            ]);

            return $display;
        });

        /**
         * Where to display the sidebar.
         */
        add_filter('sage/display_sidebar', function ($display): bool {
            static $display;

            isset($display) || $display = in_array(true, [
                // The sidebar will be displayed if any of the following return true
                is_page('faq'),
                is_singular('wpsl_stores'),
            ]);

            return $display;
        });
    }
}
