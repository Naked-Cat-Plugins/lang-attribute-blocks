<?php
/**
 * Plugin Name:          Language Attribute for Container Blocks and Pages/Posts
 * Plugin URI:           https://wordpress.org/plugins/lang-attribute-blocks/
 * Description:          Add `lang` and `dir` attributes to Group, Columns, Cover, and other specific WordPress Blocks, Templates, or to specific Posts/pages.
 * Version:              3.4
 * Author:               Naked Cat Plugins (by Webdados)
 * Author URI:           https://nakedcatplugins.com
 * Text Domain:          lang-attribute-blocks
 * Requires at least:    6.6
 * Tested up to:         7.1
 * Requires PHP:         7.2
 * License:              GPLv3
 **/

namespace NakedCatPlugins\LangAttr;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Set the plugin's main file constant
define( 'NAKEDCATPLUGINS_LANG_ATTRIBUTE_BLOCKS_FILE', __FILE__ );

/**
 * Initialize the plugin.
 *
 * This function serves as the main entry point for the plugin. It ensures
 * the class is loaded and returns the singleton instance.
 *
 * @since 1.0
 * @return Lang_Attribute_Blocks The singleton instance of the plugin class.
 */
function init_plugin() {
	// Load the main class
	require_once 'includes/class-lang-attribute-blocks.php';
	// Return the singleton instance
	return Lang_Attribute_Blocks::get_instance();
}

// Initialize the plugin
init_plugin();

/**
 * On activation, ask for the settings to open on the next wp-admin page: only when the plugin is
 * activated alone in wp-admin, never on a bulk activation, the REST API or WP-CLI.
 *
 * @return void
 */
function activation() {
	if (
		( defined( 'WP_CLI' ) && WP_CLI )
		|| ! is_admin()
		|| isset( $_REQUEST['checked'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	) {
		return;
	}
	set_transient( 'nakedcatplugins_lang_attr_activation_redirect_' . get_current_user_id(), true, 30 );
}
register_activation_hook( __FILE__, __NAMESPACE__ . '\\activation' );

/**
 * Open the plugin's settings, on Settings > Writing, after a single activation.
 *
 * @hook admin_init
 * @return void
 */
function activation_redirect() {
	// WP-CLI also fires admin_init, for its plugin commands, and the redirect would end the command. Do not redirect during AJAX requests either.
	if ( wp_doing_ajax() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	$transient_key = 'nakedcatplugins_lang_attr_activation_redirect_' . get_current_user_id();
	if ( get_transient( $transient_key ) ) {
		delete_transient( $transient_key );
		// Do not redirect on bulk activation.
		if ( ! isset( $_GET['activate-multi'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			wp_safe_redirect( admin_url( 'options-writing.php#nakedcatplugins-lang-attr-settings' ) );
			exit;
		}
	}
}
add_action( 'admin_init', __NAMESPACE__ . '\\activation_redirect' );

/* If you're reading this you must know what you're doing ;-) Greetings from sunny Portugal! */
