<?php
/**
 * Setup: registration, activation hook, actions, filters, shortcodes.
 */

namespace azurecurve\ThemeSwitcher;

// Activation hook.
register_activation_hook( PLUGIN_FILE, __NAMESPACE__ . '\\activate' );

// Actions.
add_action( 'admin_menu',             __NAMESPACE__ . '\\create_admin_menu' );
add_action( 'plugins_loaded',         __NAMESPACE__ . '\\load_languages' );
add_action( 'admin_init',             __NAMESPACE__ . '\\register_admin_styles' );
add_action( 'admin_enqueue_scripts',  __NAMESPACE__ . '\\enqueue_admin_styles' );
add_action( 'admin_init',             __NAMESPACE__ . '\\register_admin_scripts' );
add_action( 'admin_enqueue_scripts',  __NAMESPACE__ . '\\enqueue_admin_scripts' );
add_action( 'init',                   __NAMESPACE__ . '\\register_frontend_styles' );
add_action( 'init',                   __NAMESPACE__ . '\\register_frontend_scripts' );
add_action( 'widgets_init',           __NAMESPACE__ . '\\register_widget' );
add_action( 'init',                   __NAMESPACE__ . '\\set_theme_cookie' );
add_action( 'admin_post_' . PLUGIN_UNDERSCORE . '_save_options', __NAMESPACE__ . '\\save_options' );

// Shortcode.
add_shortcode( 'theme_switcher', __NAMESPACE__ . '\\shortcode_theme_switcher' );

// Filters.
add_filter( 'stylesheet',         __NAMESPACE__ . '\\filter_stylesheet' );
add_filter( 'template',           __NAMESPACE__ . '\\filter_template' );
add_filter( 'plugin_action_links', __NAMESPACE__ . '\\add_plugin_action_link', 10, 2 );

$plugin_slug_for_um = plugin_basename( trim( PLUGIN_FILE ) );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_path', __NAMESPACE__ . '\\custom_image_path' );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_url',  __NAMESPACE__ . '\\custom_image_url' );
