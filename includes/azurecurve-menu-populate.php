<?php
/**
 * Menu Version 3.0 — populate the azurecurve shared plugin menu.
 */

namespace azurecurve\ThemeSwitcher;

add_action( 'admin_init', __NAMESPACE__ . '\\populate_azurecurve_menu' );

/**
 * Populate the list of azurecurve plugins in the shared menu option.
 *
 * @since 2.0.0
 */
function populate_azurecurve_menu(): void {
	require_once 'azurecurve-plugins.php';

	$plugin_menu = get_option( 'azrcrv-plugin-menu' );

	foreach ( $azurecurve_plugins as $plugin_name => $plugin_details ) {
		if ( isset( $plugin_menu[ $plugin_name ] ) ) {
			if ( strtotime( $plugin_menu[ $plugin_name ]['updated'] ) <= strtotime( $plugin_details['updated'] ) ) {
				$plugin_menu[ $plugin_name ] = $plugin_details;
			}
		} else {
			$plugin_menu[ $plugin_name ] = $plugin_details;
		}
	}

	ksort( $plugin_menu );

	update_option( 'azrcrv-plugin-menu', $plugin_menu );
}
