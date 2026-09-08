<?php
/*
	defaults tab - default inline styling applied to every page-index entry,
	unless overridden per-page via the 'azrcrv-pi-color'/'azrcrv-pi-background'
	custom fields.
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

$settings = get_settings();

/**
 * Text-input fields on this tab: name => array( label, description ).
 */
$fields = array(
	'color'      => array(
		esc_html__( 'Color', 'azrcrv-pi' ),
		sprintf( esc_html__( 'Set default color (e.g. %1$s#FFF%2$s or %1$sblack%2$s).', 'azrcrv-pi' ), '<strong>', '</strong>' ),
	),
	'background' => array(
		esc_html__( 'Background Color', 'azrcrv-pi' ),
		sprintf( esc_html__( 'Set default background color (e.g. %1$s#000%2$s or %1$swhite%2$s).', 'azrcrv-pi' ), '<strong>', '</strong>' ),
	),
	'width'      => array(
		esc_html__( 'Width', 'azrcrv-pi' ),
		sprintf( esc_html__( 'Set default width (e.g. %1$s48&#37;%2$s or %1$s300px%2$s).', 'azrcrv-pi' ), '<strong>', '</strong>' ),
	),
	'height'     => array(
		esc_html__( 'Height', 'azrcrv-pi' ),
		sprintf( esc_html__( 'Set default height (e.g. %1$s100px%2$s).', 'azrcrv-pi' ), '<strong>', '</strong>' ),
	),
	'lineheight' => array(
		esc_html__( 'Line Height', 'azrcrv-pi' ),
		sprintf( esc_html__( 'Set default line height (e.g. %1$s100px%2$s).', 'azrcrv-pi' ), '<strong>', '</strong>' ),
	),
	'margin'     => array(
		esc_html__( 'Margin', 'azrcrv-pi' ),
		sprintf( esc_html__( 'Set default margin (e.g. %1$s6px%2$s).', 'azrcrv-pi' ), '<strong>', '</strong>' ),
	),
	'padding'    => array(
		esc_html__( 'Padding', 'azrcrv-pi' ),
		sprintf( esc_html__( 'Set default padding (e.g. %1$s3px 2px 3px 2px%2$s).', 'azrcrv-pi' ), '<strong>', '</strong>' ),
	),
	'textalign'  => array(
		esc_html__( 'Text Align', 'azrcrv-pi' ),
		sprintf( esc_html__( 'Set default text align (e.g. %1$scenter%2$s or %1$sleft%2$s).', 'azrcrv-pi' ), '<strong>', '</strong>' ),
	),
	'fontweight' => array(
		esc_html__( 'Font-Weight', 'azrcrv-pi' ),
		sprintf( esc_html__( 'Set default font-weight (e.g. %1$s900%2$s).', 'azrcrv-pi' ), '<strong>', '</strong>' ),
	),
	'border'     => array(
		esc_html__( 'Border', 'azrcrv-pi' ),
		sprintf( esc_html__( 'Set default border as %1$swidth style color%2$s (e.g. %1$s3px solid red%2$s or %1$s2px dashed #ff0000%2$s). Must be exactly those three parts - other values are rejected for security reasons.', 'azrcrv-pi' ), '<strong>', '</strong>' ),
	),
);
?>

<table class="form-table azrcrv-pi-settings" role="presentation">
	<tbody>
		<tr>
			<th scope="row" colspan="2">
				<p><?php printf( esc_html__( '%1$s and %2$s custom fields can be applied to a page to change the color of a specific page\'s appearance in the page index.', 'azrcrv-pi' ), '<code>azrcrv-pi-color</code>', '<code>azrcrv-pi-background</code>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup plus already-escaped translated text. ?></p>
				<p><?php esc_html_e( 'If the options are blank then the defaults in the plugin\'s CSS will be used.', 'azrcrv-pi' ); ?></p>
			</th>
		</tr>
		<?php foreach ( $fields as $name => $field ) : ?>
			<?php list( $label, $description ) = $field; ?>
			<tr>
				<th scope="row"><?php echo $label; // phpcs:ignore. ?></th>
				<td>
					<input type="text" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $settings[ $name ] ); ?>" class="regular-text" />
					<p class="description"><?php echo $description; // phpcs:ignore. ?></p>
				</td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>
