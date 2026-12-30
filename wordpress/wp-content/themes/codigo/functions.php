<?php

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
    wp_die(__('Error locating autoloader. Please run <code>composer install</code>.', 'sage'));
}

require $composer;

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

\Roots\Acorn\Application::configure()
    ->withProviders([
        App\Providers\ThemeServiceProvider::class,
    ])
    ->boot();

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

// Array of files to include in the customisation of the theme.
$customCollection = array(
    'setup',
    'filters',
    'actions',
    'functions',
    'shortcodes'
    //'/codigo-extras.php',
    //'/codigo-class-wp-bootstrap-navwalker.php',
    //'/codigo-custom-post-types.php',
    //'/codigo-rest-api.php',
    //'/codigo-blocks.php',
);

if (class_exists('WPSEO_Options')) {
    $customCollection[] = 'PluginCustomisations/yoast-seo';
}

if (class_exists('Default_Admin_Color_Scheme')) {
    //$customCollection[] = 'PluginCustomisations/default-admin-color-scheme';
}

if ( class_exists('MetaSliderPro')) {
    $customCollection[] = 'PluginCustomisations/metasliderpro';
}

if ( class_exists('Gutenkit')) {
    $customCollection[] = 'PluginCustomisations/gutenkit';
}

// Include files.
collect($customCollection)->each(function ($file) {
    if (!locate_template($file = "app/{$file}.php", true, true)) {
        wp_die(
            /* translators: %s is replaced with the relative file path */
            sprintf(__('Error locating <code>%s</code> for inclusion.', 'sage'), $file)
        );
    }
});
