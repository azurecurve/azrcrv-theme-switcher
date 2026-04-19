<?php
/**
 * Uninstall: remove all plugin options from the database.
 *
 * This file is executed by WordPress when the plugin is deleted via the
 * Plugins screen. It must NOT be called directly.
 *
 * @since 2.0.0
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	die();
}

$option_keys = array(
	'azrcrv-ts',
	'widget_azrcrv-ts',
);

if ( function_exists( 'is_multisite' ) && is_multisite() ) {
	global $wpdb;

	$blog_ids         = $wpdb->get_col( "SELECT blog_id FROM $wpdb->blogs" );
	$original_blog_id = get_current_blog_id();

	foreach ( $blog_ids as $blog_id ) {
		switch_to_blog( $blog_id );
		foreach ( $option_keys as $key ) {
			delete_option( $key );
		}
	}

	switch_to_blog( $original_blog_id );

	// Remove site-level option too.
	delete_site_option( 'widget_azrcrv-ts' );
} else {
	foreach ( $option_keys as $key ) {
		delete_option( $key );
	}
}
