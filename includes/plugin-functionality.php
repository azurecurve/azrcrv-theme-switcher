<?php
/**
 * Core plugin functionality: cookie handling, theme filters, markup generation.
 */

namespace azurecurve\ThemeSwitcher;

/**
 * Activation hook — migrate legacy options and write defaults.
 *
 * @since 2.0.0
 *
 * @param bool $networkwide Whether the plugin is being activated network-wide.
 */
function activate( bool $networkwide ): void {
	if ( function_exists( 'is_multisite' ) && is_multisite() ) {
		if ( $networkwide ) {
			global $wpdb;
			$blog_ids         = $wpdb->get_col( "SELECT blog_id FROM $wpdb->blogs" );
			$original_blog_id = get_current_blog_id();

			foreach ( $blog_ids as $blog_id ) {
				switch_to_blog( $blog_id );
				migrate_legacy_options();
			}

			switch_to_blog( $original_blog_id );

			// Migrate legacy site-level widget option.
			if ( get_site_option( 'widget_azrcrv-ts' ) === false ) {
				$legacy = get_option( 'widget_azc-ts-theme-switcher-widget' );
				if ( $legacy !== false ) {
					add_site_option( 'widget_azrcrv-ts', $legacy );
				}
			}
		} else {
			migrate_legacy_options();
		}
	} else {
		migrate_legacy_options();
	}
}

/**
 * Migrate legacy widget option and write defaults if not already present.
 *
 * @since 2.0.0
 */
function migrate_legacy_options(): void {
	// Migrate legacy widget registration.
	if ( get_option( 'widget_azrcrv-ts' ) === false ) {
		$legacy = get_option( 'widget_azc-ts-theme-switcher-widget' );
		if ( $legacy !== false ) {
			add_option( 'widget_azrcrv-ts', $legacy );
		}
	}

	// Ensure plugin options row exists with defaults.
	get_option_with_defaults( PLUGIN_HYPHEN );
}

/**
 * Handle theme-switch request and set cookie.
 *
 * Security: nonce verified, theme name validated against installed themes,
 * access restriction checked before any cookie is written.
 *
 * @since 1.0.0
 */
function set_theme_cookie(): void {
	if ( empty( $_GET['wptheme'] ) ) {
		return;
	}

	// Verify nonce.
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), 'azrcrv_ts_switch' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'azrcrv-ts' ) );
	}

	$options = get_option_with_defaults( PLUGIN_HYPHEN );

	// Enforce access restriction.
	if ( ! empty( $options['restrict-to-admins'] ) && $options['restrict-to-admins'] == 1 ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_safe_redirect( esc_url_raw( remove_query_arg( array( 'wptheme', '_wpnonce' ) ) ) );
			exit;
		}
	} elseif ( ! empty( $options['restrict-to-logged-in'] ) && $options['restrict-to-logged-in'] == 1 ) {
		if ( ! is_user_logged_in() ) {
			wp_safe_redirect( esc_url_raw( remove_query_arg( array( 'wptheme', '_wpnonce' ) ) ) );
			exit;
		}
	}

	$requested = sanitize_text_field( wp_unslash( $_GET['wptheme'] ) );

	// "reset" is a special value that clears the cookie.
	if ( $requested === '__reset__' ) {
		$expire = time() - 3600;
		setcookie( 'wptheme' . COOKIEHASH, '', $expire, COOKIEPATH );
		wp_safe_redirect( esc_url_raw( remove_query_arg( array( 'wptheme', '_wpnonce' ) ) ) );
		exit;
	}

	// Validate against installed theme names.
	$valid_names = array_map(
		static fn( $t ) => $t->get( 'Name' ),
		(array) wp_get_themes()
	);

	if ( ! in_array( $requested, $valid_names, true ) ) {
		wp_safe_redirect( esc_url_raw( remove_query_arg( array( 'wptheme', '_wpnonce' ) ) ) );
		exit;
	}

	$duration_days = isset( $options['cookie-duration'] ) ? (int) $options['cookie-duration'] : 347;
	$expire        = $duration_days > 0 ? time() + ( $duration_days * DAY_IN_SECONDS ) : 0;

	setcookie( 'wptheme' . COOKIEHASH, $requested, $expire, COOKIEPATH );

	wp_safe_redirect( esc_url_raw( remove_query_arg( array( 'wptheme', '_wpnonce' ) ) ) );
	exit;
}

/**
 * Read the selected theme name from the cookie.
 *
 * @since 1.0.0
 *
 * @return string Theme name, or empty string if not set.
 */
function get_theme_from_cookie(): string {
	if ( ! empty( $_COOKIE[ 'wptheme' . COOKIEHASH ] ) ) {
		return sanitize_text_field( wp_unslash( $_COOKIE[ 'wptheme' . COOKIEHASH ] ) );
	}
	return '';
}

/**
 * Look up and validate the WP_Theme object for the cookie-stored theme name.
 *
 * Returns null if no valid installed theme matches.
 *
 * @since 1.0.0
 *
 * @return \WP_Theme|null
 */
function get_validated_theme_object(): ?\WP_Theme {
	$theme_name = get_theme_from_cookie();

	if ( empty( $theme_name ) ) {
		return null;
	}

	foreach ( (array) wp_get_themes() as $theme_data ) {
		if ( $theme_name === $theme_data->get( 'Name' ) ) {
			$theme = wp_get_theme( $theme_data->get_stylesheet() );

			if ( $theme->exists() && ( ! isset( $theme['Status'] ) || $theme['Status'] === 'publish' ) ) {
				return $theme;
			}
		}
	}

	return null;
}

/**
 * Filter: return stylesheet for the user-selected theme.
 *
 * @since 1.0.0
 *
 * @param string $stylesheet Default stylesheet.
 * @return string
 */
function filter_stylesheet( string $stylesheet = '' ): string {
	$theme = get_validated_theme_object();
	return $theme ? $theme->get_stylesheet() : $stylesheet;
}

/**
 * Filter: return template for the user-selected theme.
 *
 * @since 1.0.0
 *
 * @param string $template Default template.
 * @return string
 */
function filter_template( string $template = '' ): string {
	$theme = get_validated_theme_object();
	return $theme ? $theme->get_template() : $template;
}

/**
 * Shortcode handler for [theme_switcher].
 *
 * Accepted attributes: display (dropdown|list), prefix, with.
 *
 * @since 2.0.0
 *
 * @param array|string $atts Shortcode attributes.
 * @return string HTML output.
 */
function shortcode_theme_switcher( $atts ): string {
	$atts = shortcode_atts(
		array(
			'display' => '',
			'prefix'  => '',
			'with'    => '',
		),
		$atts,
		'theme_switcher'
	);

	$instance = array(
		'displaytype' => sanitize_text_field( $atts['display'] ),
		'prefix'      => sanitize_text_field( $atts['prefix'] ),
		'with'        => sanitize_text_field( $atts['with'] ),
	);

	enqueue_frontend_styles();
	enqueue_frontend_scripts();

	return get_switcher_markup( $instance['displaytype'], $instance );
}

/**
 * Build and return the theme-switcher HTML.
 *
 * All output is properly escaped. No inline styles. All elements carry
 * namespaced azrcrv-ts-* CSS classes and a data-azrcrv-ts attribute on
 * the outer wrapper for JS targeting.
 *
 * @since 1.0.0
 *
 * @param string $style    'dropdown' or 'list'. Falls back to plugin setting.
 * @param array  $instance Widget/shortcode instance settings.
 * @return string HTML output.
 */
function get_switcher_markup( string $style = '', array $instance = array() ): string {
	$options = get_option_with_defaults( PLUGIN_HYPHEN );

	// Resolve display style: instance > argument > global setting.
	if ( empty( $style ) ) {
		$style = isset( $instance['displaytype'] ) && $instance['displaytype'] !== ''
			? $instance['displaytype']
			: $options['display-type'];
	}
	$style = in_array( $style, array( 'dropdown', 'list' ), true ) ? $style : 'dropdown';

	$prefix        = isset( $instance['prefix'] ) ? $instance['prefix'] : $options['excluded-prefix'];
	$with          = isset( $instance['with'] )   ? $instance['with']   : $options['included-substring'];
	$default_theme = wp_get_theme();

	// Cache theme names (not URLs) per filter combination.
	$cache_key   = 'azrcrv_ts_theme_names_' . md5( $prefix . '|' . $with );
	$theme_names = wp_cache_get( $cache_key, 'azrcrv-ts' );

	if ( false === $theme_names ) {
		$themes = (array) wp_get_themes( array( 'allowed' => 'site' ) );

		// On multisite, optionally filter to network-allowed themes.
		if ( function_exists( 'is_multisite' ) && is_multisite() && ! empty( $options['use-network-allowedthemes'] ) ) {
			$allowed_themes = (array) get_site_option( 'allowedthemes' );
			foreach ( $themes as $key => $theme ) {
				if ( ! isset( $allowed_themes[ esc_html( $theme->get_stylesheet() ) ] ) ) {
					unset( $themes[ $key ] );
				}
			}
		}

		$theme_names = array();

		foreach ( $themes as $theme_data ) {
			$name = $theme_data->get( 'Name' );

			if ( empty( $name ) ) {
				continue;
			}
			if ( isset( $theme_data['Status'] ) && $theme_data['Status'] !== 'publish' ) {
				continue;
			}
			if ( $prefix !== '' && strpos( $name, $prefix ) === 0 ) {
				continue;
			}
			if ( $with !== '' && stripos( $name, $with ) === false ) {
				continue;
			}

			$theme_names[] = $name;
		}

		sort( $theme_names );
		wp_cache_set( $cache_key, $theme_names, 'azrcrv-ts' );
	}

	$current_theme_name = get_theme_from_cookie();
	$show_reset         = ! empty( $options['show-reset'] ) && $options['show-reset'] == 1;
	$reset_label        = ! empty( $options['reset-label'] ) ? $options['reset-label'] : esc_html__( 'Site Default', 'azrcrv-ts' );
	$show_indicator     = ! empty( $options['show-current-indicator'] ) && $options['show-current-indicator'] == 1;

	$reset_url = add_query_arg(
		array(
			'wptheme'  => '__reset__',
			'_wpnonce' => wp_create_nonce( 'azrcrv_ts_switch' ),
		)
	);

	$ts = '';

	if ( 'dropdown' === $style ) {
		$ts .= '<div class="azrcrv-ts-switcher azrcrv-ts-switcher--dropdown" data-azrcrv-ts="wrapper">';
		$ts .= '<form class="azrcrv-ts-form" method="get" action="">';
		$ts .= '<select class="azrcrv-ts-select" name="wptheme" id="azrcrv-ts-select">';

		// Reset option.
		if ( $show_reset ) {
			$reset_class = 'azrcrv-ts-option azrcrv-ts-option--reset';
			if ( empty( $current_theme_name ) && $show_indicator ) {
				$reset_class .= ' azrcrv-ts-option--active';
			}
			$ts .= sprintf(
				'<option value="%1$s" class="%2$s"%3$s>%4$s</option>',
				esc_attr( $reset_url ),
				esc_attr( $reset_class ),
				( empty( $current_theme_name ) && $show_indicator ) ? ' selected="selected"' : '',
				esc_html( $reset_label )
			);
		}

		foreach ( $theme_names as $theme_name ) {
			$url      = build_switch_url( $theme_name );
			$is_active = is_theme_active( $theme_name, $current_theme_name, $default_theme );

			$option_class = 'azrcrv-ts-option';
			if ( $is_active && $show_indicator ) {
				$option_class .= ' azrcrv-ts-option--active';
			}

			$ts .= sprintf(
				'<option value="%1$s" class="%2$s"%3$s>%4$s</option>',
				esc_attr( $url ),
				esc_attr( $option_class ),
				( $is_active && $show_indicator ) ? ' selected="selected"' : '',
				esc_html( $theme_name )
			);
		}

		$ts .= '</select>';
		$ts .= '<input type="hidden" name="_wpnonce" value="' . esc_attr( wp_create_nonce( 'azrcrv_ts_switch' ) ) . '" />';
		$ts .= '<button type="submit" class="azrcrv-ts-submit">' . esc_html__( 'Switch', 'azrcrv-ts' ) . '</button>';
		$ts .= '</form>';
		$ts .= '</div>';
	} else {
		$ts .= '<ul class="azrcrv-ts-switcher azrcrv-ts-switcher--list" data-azrcrv-ts="wrapper">';

		if ( $show_reset ) {
			$item_class = 'azrcrv-ts-item azrcrv-ts-item--reset';
			if ( empty( $current_theme_name ) && $show_indicator ) {
				$item_class .= ' azrcrv-ts-item--active';
				$ts         .= sprintf( '<li class="%1$s">%2$s</li>', esc_attr( $item_class ), esc_html( $reset_label ) );
			} else {
				$ts .= sprintf(
					'<li class="%1$s"><a class="azrcrv-ts-link" href="%2$s">%3$s</a></li>',
					esc_attr( $item_class ),
					esc_url( $reset_url ),
					esc_html( $reset_label )
				);
			}
		}

		foreach ( $theme_names as $theme_name ) {
			$url       = build_switch_url( $theme_name );
			$is_active = is_theme_active( $theme_name, $current_theme_name, $default_theme );

			$item_class = 'azrcrv-ts-item';
			if ( $is_active && $show_indicator ) {
				$item_class .= ' azrcrv-ts-item--active';
				$ts         .= sprintf( '<li class="%1$s">%2$s</li>', esc_attr( $item_class ), esc_html( $theme_name ) );
			} else {
				$ts .= sprintf(
					'<li class="%1$s"><a class="azrcrv-ts-link" href="%2$s">%3$s</a></li>',
					esc_attr( $item_class ),
					esc_url( $url ),
					esc_html( $theme_name )
				);
			}
		}

		$ts .= '</ul>';
	}

	return $ts;
}

/**
 * Build a nonce-protected theme-switch URL for the current page.
 *
 * @since 2.0.0
 *
 * @param string $theme_name Theme display name.
 * @return string URL string.
 */
function build_switch_url( string $theme_name ): string {
	return add_query_arg(
		array(
			'wptheme'  => rawurlencode( $theme_name ),
			'_wpnonce' => wp_create_nonce( 'azrcrv_ts_switch' ),
		)
	);
}

/**
 * Determine whether a given theme name is the currently active selection.
 *
 * @since 2.0.0
 *
 * @param string    $theme_name         Candidate theme name.
 * @param string    $current_theme_name Theme name stored in cookie (may be empty).
 * @param \WP_Theme $default_theme      The site's configured default theme.
 * @return bool
 */
function is_theme_active( string $theme_name, string $current_theme_name, \WP_Theme $default_theme ): bool {
	if ( ! empty( $current_theme_name ) ) {
		return $current_theme_name === $theme_name;
	}
	return $theme_name === $default_theme->get( 'Name' );
}
