<?php
/*
	script/style enqueue functions - admin assets (only on this plugin's own
	admin screen or the shared azurecurve cross-plugin menu screen) and the
	front-end index stylesheet (only on pages that actually contain the
	[page-index]/[PAGE-INDEX] shortcode).
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\PageIndex;

/**
 * Prevent direct access.
 */
if ( ! defined( 'ABSPATH' ) ) {
	die();
}

/**
 * Enqueue admin CSS/JS, only on this plugin's own admin page or the shared
 * azurecurve cross-plugin menu page.
 *
 * Bug fix: the pre-2.0.0 plugin read $_GET['page'] without an isset()
 * check, throwing a PHP notice/warning on admin.php requests that don't
 * include a 'page' query var.
 *
 * Bug fix: the pre-2.0.0 plugin enqueued jQuery UI CSS/JS files
 * (libraries/jquery-ui/...) that don't exist anywhere in the plugin,
 * producing four 404 requests on every visit to this screen. The tabs are
 * now plain CSS/vanilla JS (assets/js/admin-standard.js, shared with the
 * rest of the azurecurve plugin family), so no jQuery/jQuery UI dependency
 * is enqueued at all.
 */
function enqueue_admin_assets( $hook ) {

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only page identifier, not a state-changing action.
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

	if ( PLUGIN_HYPHEN !== $page && 'azrcrv-plugin-menu' !== $page ) {
		return;
	}

	wp_enqueue_style(
		PLUGIN_HYPHEN . '-admin-standard',
		plugins_url( 'assets/css/admin-standard.css', PLUGIN_FILE ),
		array(),
		'2.0.2'
	);

	wp_enqueue_style(
		PLUGIN_HYPHEN . '-admin-pluginmenu',
		plugins_url( 'assets/css/admin-pluginmenu.css', PLUGIN_FILE ),
		array(),
		'2.0.2'
	);

	wp_enqueue_style(
		PLUGIN_HYPHEN . '-admin',
		plugins_url( 'assets/css/admin.css', PLUGIN_FILE ),
		array( PLUGIN_HYPHEN . '-admin-standard' ),
		'2.0.2'
	);

	wp_enqueue_script(
		PLUGIN_HYPHEN . '-admin-standard',
		plugins_url( 'assets/js/admin-standard.js', PLUGIN_FILE ),
		array(),
		'2.0.2',
		true
	);

	wp_enqueue_script(
		PLUGIN_HYPHEN . '-admin',
		plugins_url( 'assets/js/admin.js', PLUGIN_FILE ),
		array( PLUGIN_HYPHEN . '-admin-standard' ),
		'2.0.2',
		true
	);
}

/**
 * Front-end index stylesheet: only enqueued when the current request's
 * queried posts actually contain the shortcode, so the CSS isn't loaded
 * site-wide.
 */
function check_for_shortcode_and_enqueue_style( $posts ) {

	if ( empty( $posts ) ) {
		return $posts;
	}

	$shortcodes = array( 'page-index', 'PAGE-INDEX' );

	foreach ( $posts as $post ) {
		foreach ( $shortcodes as $shortcode ) {
			if ( has_shortcode( $post->post_content, $shortcode ) ) {
				wp_enqueue_style( PLUGIN_HYPHEN, plugins_url( 'assets/css/style.css', PLUGIN_FILE ), array(), '2.0.2' );
				return $posts;
			}
		}
	}

	return $posts;
}
