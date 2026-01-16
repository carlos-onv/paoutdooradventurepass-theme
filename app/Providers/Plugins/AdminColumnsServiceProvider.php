<?php

namespace App\Providers\Plugins;

use Illuminate\Support\ServiceProvider;

use function App\is_local_or_dev;

class AdminColumnsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        /**
         * Set the settings output directory.
         */
        add_filter('acp/storage/file/directory', function () {
            return dirname(__DIR__, 3) . '/config/acp';
        });

        /**
         * Only allow updates in development (to be deployed)
         */
        add_filter('acp/storage/file/directory/writable', function () {
            return is_local_or_dev();
        });

        /**
         * Disable the integrated Gravity Forms add-on.
         */
        add_filter('acp/addon/gravityforms/active', '__return_false');
    }
}
