<?php

use Roots\Acorn\Application;

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our theme. We will simply require it into the script here so that we
| don't have to worry about manually loading any of our classes later on.
|
*/

if (!file_exists($composer = __DIR__ . '/vendor/autoload.php')) {
    wp_die(__('Error locating autoloader. Please run <code>composer install</code>.', 'paoa'));
}

require $composer;

/*
|--------------------------------------------------------------------------
| Load .env
|--------------------------------------------------------------------------
|
| Load environment values from an .env file in the web root. Errors are
| suppressed if no .env file is present. This must be done before the
| bootloader is registered.
|
*/

$dotenv = \Dotenv\Dotenv::createImmutable(ABSPATH);
$dotenv->safeLoad();

/*
|--------------------------------------------------------------------------
| Register The Bootloader
|--------------------------------------------------------------------------
|
| The first thing we will do is schedule a new Acorn application container
| to boot when WordPress is finished loading the theme. The application
| serves as the "glue" for all the components of Laravel and is
| the IoC container for the system binding all of the various parts.
|
*/

Application::configure()
    ->withProviders([
        App\Providers\AdminServiceProvider::class,
        App\Providers\AssetsServiceProvider::class,
        App\Providers\BlocksServiceProvider::class,
        App\Providers\DuotonesServiceProvider::class,
        App\Providers\EditorServiceProvider::class,
        App\Providers\ExcerptServiceProvider::class,
        App\Providers\LoginServiceProvider::class,
        App\Providers\MediaServiceProvider::class,
        App\Providers\PostTypesServiceProvider::class,
        App\Providers\ProviderServiceProvider::class,
        App\Providers\SearchServiceProvider::class,
        App\Providers\TemplateServiceProvider::class,
        App\Providers\ThemeServiceProvider::class,
        App\Providers\TrackingServiceProvider::class,
        App\Providers\UserServiceProvider::class,
        App\Providers\Plugins\AcfServiceProvider::class,
        App\Providers\Plugins\AdminColumnsServiceProvider::class,
        App\Providers\Plugins\GravityFormsServiceProvider::class,
        App\Providers\Plugins\NestedPagesServiceProvider::class,
    ])
    ->boot()
;

/*
|--------------------------------------------------------------------------
| Register Sage Theme Files
|--------------------------------------------------------------------------
|
| Out of the box, Sage ships with categorically named theme files
| containing common functionality and setup to be bootstrapped with your
| theme. Simply add (or remove) files from the array below to change what
| is registered alongside Sage.
|
*/

collect(['helpers'])
    ->each(function ($file): void {
        if (!locate_template($file = "app/{$file}.php", true, true)) {
            wp_die(
                /* translators: %s is replaced with the relative file path */
                sprintf(__('Error locating <code>%s</code> for inclusion.', 'rtgh'), $file)
            );
        }
    })
;

/**
 * Add async and loading="async" to the Google Maps script loaded by WP Store Locator.
 */
add_filter('script_loader_tag', function ($tag, $handle) {
    if ('wpsl-js' !== $handle) {
        return $tag;
    }
    return str_replace(' src', ' async loading="async" src', $tag);
}, 10, 2);

