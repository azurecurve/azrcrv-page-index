<?php
/*
	instructions tab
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
?>

<h2><?php esc_html_e( 'Instructions', 'azrcrv-pi' ); ?></h2>

<p><?php esc_html_e( 'This plugin displays a tiled index of a page\'s child pages using a shortcode, optionally styled and integrated with the Flags, Icons and Timelines plugins.', 'azrcrv-pi' ); ?></p>

<h3><?php esc_html_e( 'Basic use', 'azrcrv-pi' ); ?></h3>
<ol>
	<li><?php printf( esc_html__( 'Add %s to any page or post.', 'azrcrv-pi' ), '<code>[page-index]</code>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static <code> markup, translated text already escaped. ?></li>
	<li><?php esc_html_e( 'With no attributes, it lists the published child pages of the page the shortcode is placed on (using each child\'s Parent Page setting).', 'azrcrv-pi' ); ?></li>
	<li><?php printf( esc_html__( 'To index a different page\'s children instead, add %1$s or %2$s.', 'azrcrv-pi' ), '<code>pageid="123"</code>', '<code>slug="page-slug"</code>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
	<li><?php printf( esc_html__( 'The alternative capitalisation %s can also be used, for editors that auto-lowercase shortcodes.', 'azrcrv-pi' ), '<code>[PAGE-INDEX]</code>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
</ol>

<h3><?php esc_html_e( 'Styling', 'azrcrv-pi' ); ?></h3>
<p><?php esc_html_e( 'The Defaults tab sets the styling used site-wide. Any of those same settings can also be overridden for a single use of the shortcode by passing it as an attribute, for example:', 'azrcrv-pi' ); ?></p>
<p><code>[page-index color="#fff" background="#000" width="200px" border="3px solid red"]</code></p>
<p><?php printf( esc_html__( 'Supported attributes: %s.', 'azrcrv-pi' ), '<code>color</code>, <code>background</code>, <code>width</code>, <code>height</code>, <code>lineheight</code>, <code>margin</code>, <code>padding</code>, <code>textalign</code>, <code>fontweight</code>, <code>border</code>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
<p><?php esc_html_e( 'For security reasons, every one of these values is validated against the specific shape that CSS property can take (e.g. a color, a length, or a "width style color" border) before it is used - a value that doesn\'t match is silently ignored rather than passed through, so these fields cannot be used to inject arbitrary CSS.', 'azrcrv-pi' ); ?></p>

<h3><?php esc_html_e( 'Per-page color overrides', 'azrcrv-pi' ); ?></h3>
<p>
	<?php
	printf(
		/* translators: 1: azrcrv-pi-color custom field name, 2: azrcrv-pi-background custom field name. */
		esc_html__( 'A single child page\'s color or background can be overridden regardless of the site-wide default, by adding a %1$s and/or %2$s custom field to that page.', 'azrcrv-pi' ),
		'<code>azrcrv-pi-color</code>',
		'<code>azrcrv-pi-background</code>'
	); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
</p>

<h3><?php esc_html_e( 'Integration with other azurecurve plugins', 'azrcrv-pi' ); ?></h3>
<p><?php esc_html_e( 'The Integration tab lets this plugin\'s index entries show a flag and/or icon next to each page, and a signifier next to pages with a Timelines entry:', 'azrcrv-pi' ); ?></p>
<ul>
	<li><?php printf( esc_html__( '%1$s: enable integration, then add a %2$s custom field (containing a flag id) to a page.', 'azrcrv-pi' ), '<strong>Flags</strong>', '<code>Flag</code>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
	<li><?php printf( esc_html__( '%1$s: enable integration, then add an %2$s custom field (containing an icon id) to a page.', 'azrcrv-pi' ), '<strong>Icons</strong>', '<code>Icon</code>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
	<li><?php printf( esc_html__( '%s: enable integration to show a signifier next to any page that has a matching Timelines entry.', 'azrcrv-pi' ), '<strong>Timelines</strong>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
</ul>
<p><?php esc_html_e( 'Each integration only has an effect if the corresponding plugin is installed and active.', 'azrcrv-pi' ); ?></p>
