<?php
/**
 * Style registration and enqueue functions.
 */

namespace azurecurve\ThemeSwitcher;

/**
 * Register admin styles.
 *
 * @since 2.0.0
 */
function register_admin_styles(): void {
	wp_register_style( PLUGIN_HYPHEN . '-admin-styles',     esc_url_raw( plugins_url( '../assets/css/admin.css',             __FILE__ ) ), array(), '2.0.0' );
	wp_register_style( 'azrcrv-admin-standard-styles',     esc_url_raw( plugins_url( '../assets/css/admin-standard.css',    __FILE__ ) ), array(), '26.4.19' );
	wp_register_style( 'azrcrv-pluginmenu-admin-styles',   esc_url_raw( plugins_url( '../assets/css/admin-pluginmenu.css',  __FILE__ ) ), array(), '26.4.19' );
}

/**
 * Enqueue admin styles on the plugin settings page and plugin menu page.
 *
 * @since 2.0.0
 */
function enqueue_admin_styles(): void {
	global $pagenow;

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ( isset( $_GET['page'] ) && in_array( $_GET['page'], array( PLUGIN_HYPHEN, 'azrcrv-plugin-menu' ), true ) )
		|| $pagenow === 'profile.php'
		|| $pagenow === 'edit-user.php'
	) {
		wp_enqueue_style( PLUGIN_HYPHEN . '-admin-styles' );
		wp_enqueue_style( 'azrcrv-admin-standard-styles' );
		wp_enqueue_style( 'azrcrv-pluginmenu-admin-styles' );
	}
}

/**
 * Register front-end stylesheet.
 *
 * @since 2.0.0
 */
function register_frontend_styles(): void {
	wp_register_style(
		PLUGIN_HYPHEN . '-frontend',
		esc_url_raw( plugins_url( '../assets/css/style.css', __FILE__ ) ),
		array(),
		'2.0.0'
	);
}

/**
 * Enqueue front-end stylesheet.
 *
 * Called from the widget output method and shortcode handler so the style is
 * only loaded when the switcher actually appears on the page.
 *
 * @since 2.0.0
 */
function enqueue_frontend_styles(): void {
	wp_enqueue_style( PLUGIN_HYPHEN . '-frontend' );
}
