<?php
/**
 * Settings functions: defaults, display, save.
 */

namespace azurecurve\ThemeSwitcher;

/**
 * Get plugin options merged with defaults.
 *
 * Uses recursive_parse_args() so partial stored arrays are always fully hydrated.
 *
 * @since 2.0.0
 *
 * @param string $option_name wp_options key.
 * @return array
 */
function get_option_with_defaults( string $option_name ): array {
	$defaults = array(
		'display-type'             => 'dropdown',
		'cookie-duration'          => 347,
		'restrict-to-admins'       => 0,
		'restrict-to-logged-in'    => 0,
		'show-current-indicator'   => 1,
		'excluded-prefix'          => '',
		'included-substring'       => '',
		'show-reset'               => 0,
		'reset-label'              => 'Site Default',
		'use-network-allowedthemes' => 1,
	);

	$options = get_option( $option_name, $defaults );
	$options = recursive_parse_args( $options, $defaults );

	return $options;
}

/**
 * Recursively merge options with defaults.
 *
 * @since 2.0.0
 *
 * @param array $args     Stored options.
 * @param array $defaults Default values.
 * @return array
 */
function recursive_parse_args( array $args, array $defaults ): array {
	$new_args = (array) $defaults;

	foreach ( $args as $key => $value ) {
		if ( is_array( $value ) && isset( $new_args[ $key ] ) ) {
			$new_args[ $key ] = recursive_parse_args( $value, $new_args[ $key ] );
		} else {
			$new_args[ $key ] = $value;
		}
	}

	return $new_args;
}

/**
 * Display the plugin settings page.
 *
 * @since 2.0.0
 */
function display_options(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'azrcrv-ts' ) );
	}

	$options = get_option_with_defaults( PLUGIN_HYPHEN );

	echo '<div id="' . esc_attr( PLUGIN_HYPHEN ) . '-general" class="wrap">';

		echo '<h1>';
			echo '<a href="' . esc_url( DEVELOPER_RAW_LINK ) . '"><img src="' . esc_url( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-right: 6px; height: 20px; width: 20px;" alt="azurecurve" /></a>';
			echo esc_html( get_admin_page_title() );
		echo '</h1>';

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['settings-updated'] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html__( 'Settings have been saved.', 'azrcrv-ts' ) . '</strong></p></div>';
	}

		require_once 'tab-settings.php';
		require_once 'tab-instructions.php';
		require_once 'tab-other-plugins.php';
		require_once 'tabs-output.php';
	?>

	</div>
	<?php
}

/**
 * Save plugin settings.
 *
 * Hooked to admin_post_{PLUGIN_UNDERSCORE}_save_options.
 *
 * @since 2.0.0
 */
function save_options(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permissions to perform this action.', 'azrcrv-ts' ) );
	}

	if ( ! empty( $_POST ) && check_admin_referer( PLUGIN_HYPHEN, PLUGIN_HYPHEN . '-nonce' ) ) {

		$options = get_option_with_defaults( PLUGIN_HYPHEN );

		$checkboxes = array(
			'restrict-to-admins',
			'restrict-to-logged-in',
			'show-current-indicator',
			'show-reset',
			'use-network-allowedthemes',
		);

		foreach ( $checkboxes as $key ) {
			$options[ $key ] = isset( $_POST[ $key ] ) ? 1 : 0;
		}

		$options['display-type'] = in_array( $_POST['display-type'] ?? '', array( 'dropdown', 'list' ), true )
			? sanitize_text_field( wp_unslash( $_POST['display-type'] ) )
			: 'dropdown';

		$duration = isset( $_POST['cookie-duration'] ) ? (int) $_POST['cookie-duration'] : 347;
		$options['cookie-duration'] = max( 0, min( 3650, $duration ) );

		$options['excluded-prefix']      = sanitize_text_field( wp_unslash( $_POST['excluded-prefix'] ?? '' ) );
		$options['included-substring']   = sanitize_text_field( wp_unslash( $_POST['included-substring'] ?? '' ) );
		$options['reset-label']          = sanitize_text_field( wp_unslash( $_POST['reset-label'] ?? 'Site Default' ) );

		update_option( PLUGIN_HYPHEN, $options );

		wp_safe_redirect( add_query_arg( 'page', PLUGIN_HYPHEN . '&settings-updated', admin_url( 'admin.php' ) ) );
		exit;
	}
}
