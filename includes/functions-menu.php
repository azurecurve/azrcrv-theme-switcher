<?php
/**
 * Admin menu functions.
 */

namespace azurecurve\ThemeSwitcher;

/**
 * Add plugin settings link on the Plugins page.
 *
 * @since 1.0.0
 *
 * @param array  $links Plugin action links.
 * @param string $file  Plugin basename.
 * @return array
 */
function add_plugin_action_link( array $links, string $file ): array {
	$this_plugin = PLUGIN_HYPHEN . '/' . PLUGIN_HYPHEN . '.php';

	if ( $file === $this_plugin ) {
		$settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=' . PLUGIN_HYPHEN ) ) . '">'
			. '<img src="' . esc_url( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-top: 2px; margin-right: -5px; height: 16px; width: 16px;" alt="azurecurve" />'
			. esc_html__( 'Settings', 'azrcrv-ts' )
			. '</a>';
		array_unshift( $links, $settings_link );
	}

	return $links;
}

/**
 * Add Theme Switcher submenu page under the azurecurve plugin menu.
 *
 * @since 1.0.0
 */
function create_admin_menu(): void {
	add_submenu_page(
		'azrcrv-plugin-menu',
		PLUGIN_NAME . ' ' . esc_html__( 'Settings', 'azrcrv-ts' ),
		PLUGIN_NAME,
		'manage_options',
		PLUGIN_HYPHEN,
		__NAMESPACE__ . '\\display_options'
	);
}
