<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use function App\is_user_trackable;

class TrackingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        add_action('wp_head', [$this, 'injectGoogleTagManager'], 99);

        add_action('wp_body_open', [$this, 'injectGoogleTagManagerPixel'], 9);
    }

    /**
     * Inject Google Tag Manager scripts into <head>.
     */
    public function injectGoogleTagManager(): void
    {
        if (!defined('GOOGLE_TAGMANAGER_ID')) {
            return;
        }

        if (!is_user_trackable()) {
            return;
        }

        ?>
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','<?php echo GOOGLE_TAGMANAGER_ID ?>');</script>
        <?php
    }

    /**
     * Inject Google Tag Manager snippet after opening body tag.
     */
    public function injectGoogleTagManagerPixel(): void
    {
        if (!defined('GOOGLE_TAGMANAGER_ID')) {
            return;
        }

        if (!is_user_trackable()) {
            return;
        }

        ?>
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo GOOGLE_TAGMANAGER_ID ?>"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <?php
    }
}
