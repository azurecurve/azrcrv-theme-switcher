<?php
/**
 * Custom image path/URL for the Update Manager integration.
 */

namespace azurecurve\ThemeSwitcher;

/**
 * Custom plugin image path for Update Manager.
 *
 * @since 1.2.0
 *
 * @param string $path Existing path.
 * @return string
 */
function custom_image_path( string $path ): string {
	return plugin_dir_path( PLUGIN_FILE ) . 'assets/pluginimages';
}

/**
 * Custom plugin image URL for Update Manager.
 *
 * @since 1.2.0
 *
 * @param string $url Existing URL.
 * @return string
 */
function custom_image_url( string $url ): string {
	return esc_url_raw( plugin_dir_url( PLUGIN_FILE ) . 'assets/pluginimages' );
}
