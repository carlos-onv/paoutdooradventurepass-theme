<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class DuotonesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Remove default duotones:
        remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');
    }
}
