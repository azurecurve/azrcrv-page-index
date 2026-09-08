<?php
/*
	settings functions - settings are stored as a single option (see
	SETTINGS_OPTION_NAME), shaped as:

	array(
		'color'                 => '',
		'background'            => '',
		'width'                 => '',
		'height'                => '',
		'lineheight'            => '',
		'margin'                => '',
		'padding'               => '',
		'textalign'             => '',
		'fontweight'            => '',
		'timeline-integration'  => 0,
		'timeline-signifier'    => '*',
		'flags-integration'     => 0,
		'flag-width'            => 16,
		'flag-position'         => 'after',
		'icons-integration'     => 0,
		'icon-position'         => 'after',
		'icon-visited'          => '',
	)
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
 * Render the admin page (Defaults/Integration/Other Plugins, in tabs).
 */
function display_admin_page() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'azrcrv-pi' ) );
	}

	echo '<div class="wrap ' . esc_attr( PLUGIN_HYPHEN ) . '-wrap">';
	echo '<h1>';
		echo '<a href="' . esc_url_raw( DEVELOPER_RAW_LINK ) . esc_attr( PLUGIN_SHORT_SLUG ) . '/"><img src="' . esc_url_raw( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-right: 6px; height: 20px; width: 20px;" alt="' . esc_attr( DEVELOPER_NAME ) . '" /></a>';
		echo esc_html( get_admin_page_title() );
	echo '</h1>';

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only status flag, not a state-changing action.
	if ( isset( $_GET[ PLUGIN_HYPHEN . '-message' ] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$message_key = sanitize_key( wp_unslash( $_GET[ PLUGIN_HYPHEN . '-message' ] ) );
		render_admin_notice( $message_key );
	}

	require_once __DIR__ . '/tabs-output.php';

	echo '</div>';
}

/**
 * Show a dismissible admin notice for a given message key, set via a
 * redirect query arg after a save action.
 */
function render_admin_notice( $message_key ) {

	$messages = array(
		'settings-saved' => array( 'success', __( 'Settings saved.', 'azrcrv-pi' ) ),
		'invalid-nonce'  => array( 'error', __( 'Security check failed - please try again.', 'azrcrv-pi' ) ),
	);

	if ( ! isset( $messages[ $message_key ] ) ) {
		return;
	}

	list( $type, $text ) = $messages[ $message_key ];
	$css_class            = 'success' === $type ? 'notice-success' : 'notice-error';

	echo '<div class="notice ' . esc_attr( $css_class ) . ' is-dismissible"><p>' . esc_html( $text ) . '</p></div>';
}

/**
 * Build a redirect URL back to the admin page with a status message.
 */
function redirect_with_message( $message_key, $extra_args = array() ) {
	$args = array_merge(
		array(
			'page'                      => PLUGIN_HYPHEN,
			PLUGIN_HYPHEN . '-message' => $message_key,
		),
		$extra_args
	);
	wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
	exit;
}

/**
 * The plugin's built-in default values - unchanged from the pre-2.0.0
 * plugin, so upgrading keeps the same defaults.
 */
function get_builtin_settings() {
	return array(
		'color'                => '',
		'background'           => '',
		'width'                => '',
		'height'               => '',
		'lineheight'           => '',
		'margin'               => '',
		'padding'              => '',
		'textalign'            => '',
		'fontweight'           => '',
		'border'               => '',
		'timeline-integration' => 0,
		'timeline-signifier'   => '*',
		'flags-integration'    => 0,
		'flag-width'           => 16,
		'flag-position'        => 'after',
		'icons-integration'    => 0,
		'icon-position'        => 'after',
		'icon-visited'         => '',
	);
}

/**
 * Get the saved settings, merged over the built-in defaults so every key is
 * always present even for a fresh install - fixes a bug in the pre-2.0.0
 * plugin where a fresh install's un-set option (get_option() returning
 * false) was read from directly in places, producing PHP warnings on a
 * never-configured settings page.
 */
function get_settings() {
	$stored = get_option( SETTINGS_OPTION_NAME, array() );

	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	return wp_parse_args( $stored, get_builtin_settings() );
}

/**
 * Persist the settings.
 */
function save_settings( $settings ) {
	update_option( SETTINGS_OPTION_NAME, $settings );
}

/**
 * Build a sanitized settings array from a submitted settings form ($_POST).
 */
function sanitize_settings_from_post( $post_data ) {

	$settings = get_settings();

	// Security: these are exactly the fields that end up inside a generated
	// style='...' attribute (see functions-shortcodes.php), so each one is
	// routed through the CSS sanitizer matching what that specific
	// property can legitimately contain - sanitize_text_field() alone
	// would happily keep a value like '#007fff; border: 3px solid red'
	// intact, which is exactly the injection this closes off. Non-styling
	// text fields (flag-position, icon-position, icon-visited,
	// timeline-signifier) keep the plain sanitize_text_field() treatment.
	$css_field_sanitizers = array(
		'color'      => __NAMESPACE__ . '\\sanitize_css_color',
		'background' => __NAMESPACE__ . '\\sanitize_css_color',
		'width'      => __NAMESPACE__ . '\\sanitize_css_dimension',
		'height'     => __NAMESPACE__ . '\\sanitize_css_dimension',
		'lineheight' => __NAMESPACE__ . '\\sanitize_css_line_height',
		'margin'     => __NAMESPACE__ . '\\sanitize_css_box',
		'padding'    => __NAMESPACE__ . '\\sanitize_css_box',
		'textalign'  => __NAMESPACE__ . '\\sanitize_css_text_align',
		'fontweight' => __NAMESPACE__ . '\\sanitize_css_font_weight',
		'border'     => __NAMESPACE__ . '\\sanitize_css_border',
	);
	foreach ( $css_field_sanitizers as $field => $sanitizer ) {
		if ( isset( $post_data[ $field ] ) ) {
			$settings[ $field ] = call_user_func( $sanitizer, $post_data[ $field ] );
		}
	}

	$text_fields = array( 'flag-position', 'icon-position', 'icon-visited', 'timeline-signifier' );
	foreach ( $text_fields as $field ) {
		if ( isset( $post_data[ $field ] ) ) {
			$settings[ $field ] = sanitize_text_field( $post_data[ $field ] );
		}
	}

	$checkbox_fields = array( 'timeline-integration', 'flags-integration', 'icons-integration' );
	foreach ( $checkbox_fields as $field ) {
		$settings[ $field ] = isset( $post_data[ $field ] ) ? 1 : 0;
	}

	if ( isset( $post_data['flag-width'] ) ) {
		// Enforce the documented 16px minimum server-side, not just via the
		// number input's `min` attribute (which a submitted form doesn't
		// have to respect).
		$settings['flag-width'] = max( 16, intval( $post_data['flag-width'] ) );
	}

	return $settings;
}

/**
 * Handle the "Save Settings" form.
 */
function handle_save_settings() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permissions to perform this action.', 'azrcrv-pi' ) );
	}

	if ( ! isset( $_POST[ PLUGIN_HYPHEN . '-nonce' ] ) || ! check_admin_referer( PLUGIN_HYPHEN . '-save-settings', PLUGIN_HYPHEN . '-nonce' ) ) {
		redirect_with_message( 'invalid-nonce' );
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce already verified above.
	$settings = sanitize_settings_from_post( wp_unslash( $_POST ) );

	save_settings( $settings );

	redirect_with_message( 'settings-saved' );
}
add_action( 'admin_post_' . PLUGIN_UNDERSCORE . '_save_settings', __NAMESPACE__ . '\\handle_save_settings' );

/**
 * Check if a given plugin (by basename) is active. Included as a local
 * helper, matching the pre-2.0.0 plugin, since is_plugin_active() itself
 * lives in an admin-only file (wp-admin/includes/plugin.php) that isn't
 * always loaded at the point this is first needed.
 */
function is_plugin_active_pi( $plugin ) {
	return in_array( $plugin, (array) get_option( 'active_plugins', array() ), true );
}
