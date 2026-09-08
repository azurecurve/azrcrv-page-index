<?php
/*
	integration tab - optional integration with the Flags, Icons and
	Timelines plugins.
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

$flags_active  = is_plugin_active_pi( 'azrcrv-flags/azrcrv-flags.php' );
$icons_active  = is_plugin_active_pi( 'azrcrv-icons/azrcrv-icons.php' );
$timelines_active = is_plugin_active_pi( 'azrcrv-timelines/azrcrv-timelines.php' );
?>

<table class="form-table azrcrv-pi-settings" role="presentation">
	<tbody>

		<tr>
			<th scope="row"><?php printf( esc_html__( 'Integrate with %s?', 'azrcrv-pi' ), '<a class="azrcrv" href="https://development.azurecurve.co.uk/classicpress-plugins/flags/">Flags</a>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static, developer-controlled URL/text. ?></th>
			<td>
				<input name="flags-integration" type="checkbox" id="flags-integration" value="1" <?php checked( $settings['flags-integration'], 1 ); ?> />
				<label for="flags-integration">
					<?php
					if ( $flags_active ) {
						printf( esc_html__( 'Enable integration with %s from %s?', 'azrcrv-pi' ), '<a class="azrcrv" href="admin.php?page=azrcrv-f">Flags</a>', DEVELOPER_LINK ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- DEVELOPER_LINK/anchor are developer-controlled constants, not user input.
					} else {
						printf( esc_html__( '%s from %s not installed/activated.', 'azrcrv-pi' ), '<a class="azrcrv" href="https://development.azurecurve.co.uk/classicpress-plugins/flags/">Flags</a>', DEVELOPER_LINK ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</label>
				<p class="description"><?php printf( esc_html__( 'Add a custom field called %s containing the required flag id to a page.', 'azrcrv-pi' ), '<strong>Flag</strong>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			</td>
		</tr>

		<tr>
			<th scope="row"><?php esc_html_e( 'Flag Width', 'azrcrv-pi' ); ?></th>
			<td>
				<input type="number" min="16" step="1" name="flag-width" value="<?php echo esc_attr( $settings['flag-width'] ); ?>" class="small-text" /> px
				<p class="description"><?php printf( esc_html__( 'Minimum flag width is %dpx.', 'azrcrv-pi' ), 16 ); ?></p>
			</td>
		</tr>

		<tr>
			<th scope="row"><?php esc_html_e( 'Flag Position', 'azrcrv-pi' ); ?></th>
			<td>
				<select name="flag-position">
					<option value="before" <?php selected( $settings['flag-position'], 'before' ); ?>><?php esc_html_e( 'Before', 'azrcrv-pi' ); ?></option>
					<option value="after" <?php selected( $settings['flag-position'], 'after' ); ?>><?php esc_html_e( 'After', 'azrcrv-pi' ); ?></option>
				</select>
			</td>
		</tr>

		<tr>
			<th scope="row"><?php printf( esc_html__( 'Integrate with %s?', 'azrcrv-pi' ), '<a class="azrcrv" href="https://development.azurecurve.co.uk/classicpress-plugins/icons/">Icons</a>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
			<td>
				<input name="icons-integration" type="checkbox" id="icons-integration" value="1" <?php checked( $settings['icons-integration'], 1 ); ?> />
				<label for="icons-integration">
					<?php
					if ( $icons_active ) {
						printf( esc_html__( 'Enable integration with %s from %s?', 'azrcrv-pi' ), '<a class="azrcrv" href="admin.php?page=azrcrv-i">Icons</a>', DEVELOPER_LINK ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					} else {
						printf( esc_html__( '%s from %s not installed/activated.', 'azrcrv-pi' ), '<a class="azrcrv" href="https://development.azurecurve.co.uk/classicpress-plugins/icons/">Icons</a>', DEVELOPER_LINK ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</label>
				<p class="description"><?php printf( esc_html__( 'Add a custom field called %s containing the required icon id to a page.', 'azrcrv-pi' ), '<strong>Icon</strong>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			</td>
		</tr>

		<tr>
			<th scope="row"><?php esc_html_e( 'Icon Position', 'azrcrv-pi' ); ?></th>
			<td>
				<select name="icon-position">
					<option value="before" <?php selected( $settings['icon-position'], 'before' ); ?>><?php esc_html_e( 'Before', 'azrcrv-pi' ); ?></option>
					<option value="after" <?php selected( $settings['icon-position'], 'after' ); ?>><?php esc_html_e( 'After', 'azrcrv-pi' ); ?></option>
				</select>
			</td>
		</tr>

		<tr>
			<th scope="row"><?php printf( esc_html__( 'Integrate with %s?', 'azrcrv-pi' ), '<a class="azrcrv" href="https://development.azurecurve.co.uk/classicpress-plugins/timelines/">Timelines</a>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
			<td>
				<input name="timeline-integration" type="checkbox" id="timeline-integration" value="1" <?php checked( $settings['timeline-integration'], 1 ); ?> />
				<label for="timeline-integration">
					<?php
					if ( $timelines_active ) {
						printf( esc_html__( 'Enable integration with %s from %s?', 'azrcrv-pi' ), '<a class="azrcrv" href="admin.php?page=azrcrv-t">Timelines</a>', DEVELOPER_LINK ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					} else {
						printf( esc_html__( '%s from %s not installed/activated.', 'azrcrv-pi' ), '<a class="azrcrv" href="https://development.azurecurve.co.uk/classicpress-plugins/timelines/">Timelines</a>', DEVELOPER_LINK ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</label>
			</td>
		</tr>

		<?php if ( $timelines_active ) : ?>
			<tr>
				<th scope="row"><?php esc_html_e( 'Timeline Signifier', 'azrcrv-pi' ); ?></th>
				<td>
					<input type="text" name="timeline-signifier" value="<?php echo esc_attr( $settings['timeline-signifier'] ); ?>" class="small-text" />
					<?php if ( $icons_active && $settings['icons-integration'] == 1 ) : ?>
						<?php esc_html_e( 'or', 'azrcrv-pi' ); ?>
						<select name="icon-visited">
							<option value="" <?php selected( $settings['icon-visited'], '' ); ?>></option>
							<?php
							// Populated by the Icons plugin's own icon list; only
							// the icon ids (array keys) are used here.
							$icons = function_exists( '\\azrcrv_i_get_icons' ) ? \azrcrv_i_get_icons() : array();
							foreach ( $icons as $icon_id => $icon ) :
								?>
								<option value="<?php echo esc_attr( $icon_id ); ?>" <?php selected( $settings['icon-visited'], $icon_id ); ?>><?php echo esc_html( $icon_id ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php endif; ?>
					<p class="description"><?php esc_html_e( 'Symbol displayed next to page index entries which have a timeline entry.', 'azrcrv-pi' ); ?></p>
				</td>
			</tr>
		<?php endif; ?>

	</tbody>
</table>
