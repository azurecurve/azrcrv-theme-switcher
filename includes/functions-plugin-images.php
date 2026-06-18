<?php
/**
 * Custom image path/URL for the Update Manager integration.
 */

namespace azurecurve\ThemeSwitcher;

/**
 * Prevent direct access.
 */
if ( ! defined( 'ABSPATH' ) ) {
	die();
}

/**
 * Custom plugin image path for Update Manager.
 */
function custom_image_path( string $path ): string {
    if (strpos($path, PLUGIN_SLUG) !== false){
        $path = plugin_dir_path( PLUGIN_FILE ).'assets/images';
    }
    return $path;
}

/**
 * Custom plugin image url.
 */
function custom_image_url( $url ) {
    if (strpos($url, PLUGIN_SLUG) !== false){
        $url = plugin_dir_url( PLUGIN_FILE ).'assets/images';
    }
    return $url;
}
