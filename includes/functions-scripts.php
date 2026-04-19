<?php
/**
 * Script registration and enqueue functions.
 */

namespace azurecurve\ThemeSwitcher;

/**
 * Register admin scripts.
 *
 * @since 2.0.0
 */
function register_admin_scripts(): void {
	wp_register_script( PLUGIN_HYPHEN . '-admin-jquery',    esc_url_raw( plugins_url( '../assets/jquery/admin.js',           __FILE__ ) ), array(), '2.0.0', true );
	wp_register_script( 'azrcrv-admin-standard-jquery',    esc_url_raw( plugins_url( '../assets/jquery/admin-standard.js',  __FILE__ ) ), array(), '22.3.2', true );
}

/**
 * Enqueue admin scripts on the plugin settings page.
 *
 * @since 2.0.0
 */
function enqueue_admin_scripts(): void {
	global $pagenow;

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ( isset( $_GET['page'] ) && in_array( $_GET['page'], array( PLUGIN_HYPHEN, 'azrcrv-plugin-menu' ), true ) )
		|| $pagenow === 'profile.php'
		|| $pagenow === 'edit-user.php'
	) {
		wp_enqueue_script( PLUGIN_HYPHEN . '-admin-jquery' );
		wp_enqueue_script( 'azrcrv-admin-standard-jquery' );
	}
}

/**
 * Register front-end scripts.
 *
 * @since 2.0.0
 */
function register_frontend_scripts(): void {
	wp_register_script(
		PLUGIN_HYPHEN . '-frontend',
		esc_url_raw( plugins_url( '../assets/jquery/frontend.js', __FILE__ ) ),
		array( 'jquery' ),
		'2.0.0',
		true
	);
}

/**
 * Enqueue front-end script for progressive dropdown enhancement.
 *
 * Called from widget output and shortcode handler.
 *
 * @since 2.0.0
 */
function enqueue_frontend_scripts(): void {
	wp_enqueue_script( PLUGIN_HYPHEN . '-frontend' );
}
