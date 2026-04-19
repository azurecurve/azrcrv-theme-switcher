<?php
/**
 * Other plugins tab content.
 */

namespace azurecurve\ThemeSwitcher;

$plugin_array = get_option( 'azrcrv-plugin-menu' );

$plugin_list = '';
if ( is_array( $plugin_array ) ) {
	foreach ( $plugin_array as $plugin_name => $plugin_details ) {
		if ( isset( $plugin_details['retired'] ) && $plugin_details['retired'] == 1 ) {
			continue;
		}
		$alternative_color = '';
		if ( isset( $plugin_details['bright'] ) && $plugin_details['bright'] == 1 ) {
			$alternative_color = 'bright-';
		}
		if ( isset( $plugin_details['premium'] ) && $plugin_details['premium'] == 1 ) {
			$alternative_color = 'premium-';
		}
		if ( ! is_plugin_active( $plugin_details['plugin_link'] ) ) {
			$plugin_list .= '<a href="' . esc_url( $plugin_details['dev_URL'] ) . '" class="azrcrv-' . esc_attr( $alternative_color ) . 'plugin-index">' . esc_html( $plugin_name ) . '</a>';
		}
	}
}

$tab_plugins_label = esc_html__( 'Other Plugins', 'azrcrv-ts' );

$tab_plugins = '
<table class="form-table azrcrv-settings">

	<tr>
		<td scope="row" colspan="2">
			<p>' .
				sprintf(
					esc_html__( '%1$s was one of the first plugin developers to start developing for ClassicPress; all plugins are available from %2$s and are integrated with the %3$s plugin for fully integrated, no hassle, updates.', 'azrcrv-ts' ),
					'<strong>' . DEVELOPER_SHORTNAME . '</strong>',
					DEVELOPER_LINK,
					'<a href="https://directory.classicpress.net/plugins/update-manager/">Update Manager</a>'
				)
			. '</p>
			<p>' .
				sprintf(
					esc_html__( 'Other plugins available from %s which you are not using are:', 'azrcrv-ts' ),
					'<strong>' . DEVELOPER_NAME . '</strong>'
				)
			. '</p>
		</td>
	</tr>

	<tr>
		<td scope="row" colspan="2">
			' . $plugin_list . '
		</td>
	</tr>

</table>';
