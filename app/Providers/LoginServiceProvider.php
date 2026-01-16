<?php

namespace App\Providers;

use Illuminate\View\ComponentAttributeBag;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

use function Roots\view;

class LoginServiceProvider extends ServiceProvider
{
    use \App\Traits\HasStyle;

    public function register(): void
    {
        add_action('login_enqueue_scripts', [$this, 'loadStyles']);
        add_action('login_head', [$this, 'loadViteHmrClient']);

        add_filter('login_headertext', [$this, 'setLogo']);
    }

    public function loadStyles(): void
    {
        wp_enqueue_style('login-style', $this->asset('login'));
    }

    /**
     * Inject logo component above login box
     */
    public function setLogo($text): string
    {
        return sprintf(
            '<img class="logo" src="%1$s" width="200" alt="logo" />',
            Vite::asset('resources/images/logo.png'),
        );
    }
}
