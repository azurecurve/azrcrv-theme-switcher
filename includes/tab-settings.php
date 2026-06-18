<?php
/**
 * Settings tab content.
 */

namespace azurecurve\ThemeSwitcher;

$tab_settings_label = PLUGIN_NAME . ' ' . esc_html__( 'Settings', 'azrcrv-ts' );

$tab_settings = '
<table class="form-table azrcrv-settings">

	<tr>
		<th scope="row" colspan="2">
			<label for="explanation">
				' . esc_html__( 'Theme Switcher allows site visitors to switch between installed themes on the front end.', 'azrcrv-ts' ) . '
			</label>
		</th>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'Display', 'azrcrv-ts' ) . '</h2>
		</th>
	</tr>

	<tr>
		<th scope="row">
			<label for="display-type">' . esc_html__( 'Default display type', 'azrcrv-ts' ) . '</label>
		</th>
		<td>
			<select name="display-type" id="display-type">
				<option value="dropdown"' . selected( $options['display-type'], 'dropdown', false ) . '>' . esc_html__( 'Dropdown', 'azrcrv-ts' ) . '</option>
				<option value="list"' . selected( $options['display-type'], 'list', false ) . '>' . esc_html__( 'List', 'azrcrv-ts' ) . '</option>
			</select>
			<span class="description">' . esc_html__( 'Default display style. Individual widgets/shortcodes can override this.', 'azrcrv-ts' ) . '</span>
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="show-current-indicator">' . esc_html__( 'Highlight active theme', 'azrcrv-ts' ) . '</label>
		</th>
		<td>
			<input name="show-current-indicator" type="checkbox" id="show-current-indicator" value="1" ' . checked( 1, $options['show-current-indicator'], false ) . ' />
			<label for="show-current-indicator">
				<span class="description">' . esc_html__( 'Mark the currently selected theme in the list or dropdown.', 'azrcrv-ts' ) . '</span>
			</label>
		</td>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'Theme Filtering', 'azrcrv-ts' ) . '</h2>
		</th>
	</tr>

	<tr>
		<th scope="row">
			<label for="excluded-prefix">' . esc_html__( 'Exclude themes with prefix', 'azrcrv-ts' ) . '</label>
		</th>
		<td>
			<input name="excluded-prefix" type="text" id="excluded-prefix" value="' . esc_attr( $options['excluded-prefix'] ) . '" class="regular-text" />
			<span class="description">' . esc_html__( 'Hide any theme whose name begins with this string. Leave blank to show all themes.', 'azrcrv-ts' ) . '</span>
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="included-substring">' . esc_html__( 'Only include themes containing', 'azrcrv-ts' ) . '</label>
		</th>
		<td>
			<input name="included-substring" type="text" id="included-substring" value="' . esc_attr( $options['included-substring'] ) . '" class="regular-text" />
			<span class="description">' . esc_html__( 'Only show themes whose name contains this string (case-insensitive). Leave blank to show all.', 'azrcrv-ts' ) . '</span>
		</td>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'Cookie', 'azrcrv-ts' ) . '</h2>
		</th>
	</tr>

	<tr>
		<th scope="row">
			<label for="cookie-duration">' . esc_html__( 'Cookie duration (days)', 'azrcrv-ts' ) . '</label>
		</th>
		<td>
			<input name="cookie-duration" type="number" id="cookie-duration" value="' . esc_attr( (string) $options['cookie-duration'] ) . '" min="0" max="3650" class="small-text" />
			<span class="description">' . esc_html__( 'How long the theme selection cookie persists in days. Set to 0 for a session cookie (cleared when browser closes).', 'azrcrv-ts' ) . '</span>
		</td>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'Access Restriction', 'azrcrv-ts' ) . '</h2>
		</th>
	</tr>

	<tr>
		<th scope="row">
			<label for="restrict-to-logged-in">' . esc_html__( 'Logged-in users only', 'azrcrv-ts' ) . '</label>
		</th>
		<td>
			<input name="restrict-to-logged-in" type="checkbox" id="restrict-to-logged-in" value="1" ' . checked( 1, $options['restrict-to-logged-in'], false ) . ' />
			<label for="restrict-to-logged-in">
				<span class="description">' . esc_html__( 'Only logged-in users may switch themes. Guest switch requests are silently ignored.', 'azrcrv-ts' ) . '</span>
			</label>
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="restrict-to-admins">' . esc_html__( 'Administrators only', 'azrcrv-ts' ) . '</label>
		</th>
		<td>
			<input name="restrict-to-admins" type="checkbox" id="restrict-to-admins" value="1" ' . checked( 1, $options['restrict-to-admins'], false ) . ' />
			<label for="restrict-to-admins">
				<span class="description">' . esc_html__( 'Only administrators (manage_options capability) may switch themes. Overrides the logged-in-only setting.', 'azrcrv-ts' ) . '</span>
			</label>
		</td>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'Reset Option', 'azrcrv-ts' ) . '</h2>
		</th>
	</tr>

	<tr>
		<th scope="row">
			<label for="show-reset">' . esc_html__( 'Include reset option', 'azrcrv-ts' ) . '</label>
		</th>
		<td>
			<input name="show-reset" type="checkbox" id="show-reset" value="1" ' . checked( 1, $options['show-reset'], false ) . ' />
			<label for="show-reset">
				<span class="description">' . esc_html__( 'Add a "Site Default" entry to the switcher that clears the cookie and restores the site\'s configured theme.', 'azrcrv-ts' ) . '</span>
			</label>
		</td>
	</tr>

	<tr>
		<th scope="row">
			<label for="reset-label">' . esc_html__( 'Reset option label', 'azrcrv-ts' ) . '</label>
		</th>
		<td>
			<input name="reset-label" type="text" id="reset-label" value="' . esc_attr( $options['reset-label'] ) . '" class="regular-text" />
			<span class="description">' . esc_html__( 'The label shown for the reset option in the switcher.', 'azrcrv-ts' ) . '</span>
		</td>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'Multisite', 'azrcrv-ts' ) . '</h2>
		</th>
	</tr>

	<tr>
		<th scope="row">
			<label for="use-network-allowedthemes">' . esc_html__( 'Respect network allow-list', 'azrcrv-ts' ) . '</label>
		</th>
		<td>
			<input name="use-network-allowedthemes" type="checkbox" id="use-network-allowedthemes" value="1" ' . checked( 1, $options['use-network-allowedthemes'], false ) . ' />
			<label for="use-network-allowedthemes">
				<span class="description">' . esc_html__( 'On multisite, only show themes permitted by the network allow-list. Disable to show all installed themes regardless of network settings.', 'azrcrv-ts' ) . '</span>
			</label>
		</td>
	</tr>

</table>';
