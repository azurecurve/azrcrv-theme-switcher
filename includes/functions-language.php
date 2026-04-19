<?php
/**
 * Language / i18n functions.
 */

namespace azurecurve\ThemeSwitcher;

/**
 * Load plugin text domain.
 *
 * @since 1.0.0
 */
function load_languages(): void {
	load_plugin_textdomain(
		'azrcrv-ts',
		false,
		dirname( plugin_basename( PLUGIN_FILE ) ) . '/assets/languages'
	);
}
