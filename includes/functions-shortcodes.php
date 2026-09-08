<?php
/*
	[page-index] / [PAGE-INDEX] shortcode - renders a tiled index of the
	child pages of the current page (or of a supplied pageid/slug), with
	optional per-page colour/background overrides and optional integration
	with the Flags, Icons and Timelines plugins.

	Both shortcode names are registered separately (rather than relying on
	one case-insensitive registration) because ClassicPress/WordPress's
	shortcode matching is case-sensitive against the tag as registered.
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

add_shortcode( 'page-index', __NAMESPACE__ . '\\display_page_index' );
add_shortcode( 'PAGE-INDEX', __NAMESPACE__ . '\\display_page_index' );

/**
 * Display page index in shortcode.
 */
function display_page_index( $atts, $content = null ) {

	$settings = get_settings();

	$color      = $settings['color'];
	$background = $settings['background'];
	$width      = $settings['width'];
	$height     = $settings['height'];
	$lineheight = $settings['lineheight'];
	$margin     = $settings['margin'];
	$textalign  = $settings['textalign'];
	$padding    = $settings['padding'];
	$fontweight = $settings['fontweight'];
	$border     = $settings['border'];

	// The shortcode itself accepts the same styling attributes as the
	// admin Defaults tab, letting a single use of the shortcode override
	// the site-wide defaults. Unlike the Defaults tab (only reachable by
	// someone with manage_options), these values come from post content -
	// anyone who can edit the post/page containing the shortcode controls
	// them - so they get exactly the same sanitization treatment below,
	// not a lesser one.
	$args = shortcode_atts(
		array(
			'pageid'     => '',
			'slug'       => '',
			'color'      => $color,
			'background' => $background,
			'width'      => $width,
			'height'     => $height,
			'lineheight' => $lineheight,
			'margin'     => $margin,
			'textalign'  => $textalign,
			'padding'    => $padding,
			'fontweight' => $fontweight,
			'border'     => $border,
		),
		$atts
	);

	$pageid = $args['pageid'];
	$slug   = sanitize_text_field( $args['slug'] );

	// Security: these values end up inside a generated style='...' HTML
	// attribute. esc_attr() (applied later, on the assembled string) only
	// prevents breaking OUT of that attribute; it does nothing to stop a
	// value smuggling in extra CSS declarations once inside it - e.g. a
	// background of '#007fff; border: 3px solid red' passes esc_attr()
	// completely untouched and renders as two real declarations. Each
	// field is validated here against the specific shape that CSS property
	// can legitimately take; anything that doesn't match is discarded
	// outright rather than partially cleaned. This runs on every source of
	// these values - the settings defaults above, the shortcode attribute
	// overrides here, and the per-page meta overrides further down - so
	// there's no path from user input to the style attribute that skips it.
	$color      = sanitize_css_color( $args['color'] );
	$background = sanitize_css_color( $args['background'] );
	$width      = sanitize_css_dimension( $args['width'] );
	$height     = sanitize_css_dimension( $args['height'] );
	$lineheight = sanitize_css_line_height( $args['lineheight'] );
	$margin     = sanitize_css_box( $args['margin'] );
	$textalign  = sanitize_css_text_align( $args['textalign'] );
	$padding    = sanitize_css_box( $args['padding'] );
	$fontweight = sanitize_css_font_weight( $args['fontweight'] );
	$border     = sanitize_css_border( $args['border'] );

	$color      = ( strlen( $color ) > 0 ) ? "color: $color;" : '';
	$background = ( strlen( $background ) > 0 ) ? "background: $background;" : '';
	$width      = ( strlen( $width ) > 0 ) ? "width: $width;" : '';
	$height     = ( strlen( $height ) > 0 ) ? "height: $height;" : '';
	$lineheight = ( strlen( $lineheight ) > 0 ) ? "line-height: $lineheight;" : '';
	$margin     = ( strlen( $margin ) > 0 ) ? "margin: $margin;" : '';
	$textalign  = ( strlen( $textalign ) > 0 ) ? "text-align: $textalign;" : '';
	$padding    = ( strlen( $padding ) > 0 ) ? "padding: $padding;" : '';
	$fontweight = ( strlen( $fontweight ) > 0 ) ? "font-weight: $fontweight;" : '';
	$border     = ( strlen( $border ) > 0 ) ? "border: $border;" : '';

	$pageid = intval( $pageid );

	global $wpdb;

	// Resolve which page's children to list: an explicit pageid wins, then
	// an explicit slug, then the page/post the shortcode is actually being
	// rendered on.
	if ( $pageid > 0 ) {
		// Use as-is.
	} elseif ( strlen( $slug ) > 0 ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		// Bug fix: the pre-2.0.0 plugin read $page->ID here with no null
		// check, which fatals on PHP 8+ (`Attempt to read property "ID" on
		// null`) for a slug that doesn't match any page. Fall back to the
		// current page instead of fataling.
		$pageid = $page ? $page->ID : get_the_ID();
	} else {
		$pageid = get_the_ID();
	}

	$page_url = get_permalink( $pageid );

	$sql = $wpdb->prepare(
		"SELECT ID, post_title, post_name FROM {$wpdb->posts} WHERE post_status = 'publish' AND post_type = 'page' AND post_parent = %d ORDER BY menu_order, post_title ASC",
		$pageid
	);

	$output = '';
	$myrows = $wpdb->get_results( $sql );

	foreach ( $myrows as $myrow ) {

		// Security: per-page custom fields are settable by anyone with
		// edit_posts capability on that page - a lower bar than the
		// manage_options settings screen - so these get the same
		// sanitize_css_color() treatment as everything else above, not an
		// exemption because they're "just a custom field".
		$overridecolor = get_post_meta( $myrow->ID, 'azrcrv-pi-color', true );
		if ( strlen( $overridecolor ) == 0 ) {
			// Legacy custom-field name, kept for sites that set it before
			// the 'azrcrv-pi-color' field name existed.
			$overridecolor = get_post_meta( $myrow->ID, 'azc_pi_color', true );
		}
		$overridecolor = sanitize_css_color( $overridecolor );
		$overridecolor = ( strlen( $overridecolor ) > 0 ) ? "color: $overridecolor;" : $color;

		$overridebackground = get_post_meta( $myrow->ID, 'azrcrv-pi-background', true );
		if ( strlen( $overridebackground ) == 0 ) {
			$overridebackground = get_post_meta( $myrow->ID, 'azc_pi_background', true );
		}
		$overridebackground = sanitize_css_color( $overridebackground );
		$overridebackground = ( strlen( $overridebackground ) > 0 ) ? "background: $overridebackground;" : $background;

		$flag_before = '';
		$flag_after  = '';
		if ( function_exists( '\\azrcrv_f_flag' ) && is_plugin_active_pi( 'azrcrv-flags/azrcrv-flags.php' ) && $settings['flags-integration'] == 1 ) {
			$flag = get_post_meta( $myrow->ID, 'Flag', true );
			if ( $flag != '' ) {
				$flag = \azrcrv_f_flag( array( 'id' => $flag, 'width' => $settings['flag-width'] . 'px' ) );
				if ( $settings['flag-position'] == 'before' ) {
					$flag_before = $flag . '&nbsp;';
				} else {
					$flag_after = '&nbsp;' . $flag;
				}
			}
		}

		$icon_before = '';
		$icon_after  = '';
		if ( function_exists( '\\azrcrv_i_icon' ) && is_plugin_active_pi( 'azrcrv-icons/azrcrv-icons.php' ) && $settings['icons-integration'] == 1 ) {
			$icon = get_post_meta( $myrow->ID, 'Icon', true );
			if ( $icon != '' ) {
				// Bug fix: the pre-2.0.0 plugin called
				// azrcrv_i_icon( array( $icon ) ) - an unkeyed array. The
				// Icons plugin expects a keyed array processed through
				// shortcode_atts() (id/width/border), matching the Flags
				// call's style below; pass 'id' explicitly rather than
				// relying on Icons' bare-shortcode-token fallback parsing.
				$icon = \azrcrv_i_icon( array( 'id' => $icon ) );
				if ( $settings['icon-position'] == 'before' ) {
					$icon_before = $icon . '&nbsp;';
				} else {
					$icon_after = '&nbsp;' . $icon;
				}
			}
		}

		// Timelines integration is implemented as a direct query against
		// that plugin's own post type/postmeta (there is no Timelines
		// function to call here), so it's only gated on the plugin being
		// active and the setting being enabled - not on a function_exists()
		// check.
		$timeline_signifier = '';
		if ( is_plugin_active_pi( 'azrcrv-timelines/azrcrv-timelines.php' ) && $settings['timeline-integration'] == 1 ) {

			$timeline_signifier_to_use = '';
			if ( function_exists( '\\azrcrv_i_icon' ) && is_plugin_active_pi( 'azrcrv-icons/azrcrv-icons.php' ) && $settings['icons-integration'] == 1 && $settings['icon-visited'] != '' ) {
				$timeline_signifier_to_use = \azrcrv_i_icon( array( 'id' => $settings['icon-visited'] ) );
			}
			if ( strlen( $timeline_signifier_to_use ) == 0 ) {
				$timeline_signifier_to_use = $settings['timeline-signifier'];
			}

			// Bug fix: the pre-2.0.0 plugin's raw SQL wrapped the %s
			// placeholder in its own literal quotes (`LIKE '%s'`) *as well
			// as* letting $wpdb->prepare() add its own quoting around the
			// substituted value, producing invalid/mismatched quoting
			// (`LIKE ''escaped-value''`) so this query never actually
			// matched anything. Fixed by using an unquoted %s placeholder.
			$timeline_exists = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(pm.meta_value) FROM {$wpdb->posts} AS p INNER JOIN {$wpdb->postmeta} AS pm ON pm.post_id = p.ID WHERE p.post_status = 'publish' AND p.post_type = 'timeline-entry' AND pm.meta_key = 'timelines_metafields' AND pm.meta_value LIKE %s",
					'%' . $wpdb->esc_like( $page_url . $myrow->post_name ) . '%'
				)
			);

			$timeline_signifier = ( $timeline_exists >= 1 ) ? '&nbsp;' . $timeline_signifier_to_use : '';
		}

		// Bug fix: $page_url, $myrow->post_name and $myrow->post_title were
		// previously concatenated into the returned HTML unescaped.
		$output .= "<a href='" . esc_url( $page_url . $myrow->post_name . '/' ) . "' class='azrcrv-pi' style='" . esc_attr( $overridecolor . ' ' . $overridebackground . ' ' . $width . ' ' . $height . ' ' . $lineheight . ' ' . $margin . ' ' . $textalign . ' ' . $padding . ' ' . $fontweight . ' ' . $border ) . "'>" . $flag_before . $icon_before . esc_html( $myrow->post_title ) . $flag_after . $icon_after . $timeline_signifier . '</a>';
	}

	return "<span class='azrcrv-pi'>" . $output . '</span>';
}
