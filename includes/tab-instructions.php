<?php
/**
 * Instructions tab content.
 */

namespace azurecurve\ThemeSwitcher;

$tab_instructions_label = esc_html__( 'Instructions', 'azrcrv-ts' );

$tab_instructions = '
<table class="form-table azrcrv-settings">

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'Using Theme Switcher', 'azrcrv-ts' ) . '</h2>
		</th>
	</tr>

	<tr>
		<td scope="row" colspan="2">
			<p>' . esc_html__( 'There are three ways to place the Theme Switcher on the front end of your site:', 'azrcrv-ts' ) . '</p>
			<ol>
				<li><strong>' . esc_html__( 'Widget', 'azrcrv-ts' ) . '</strong> — ' . esc_html__( 'Go to Appearance → Widgets and add the "Theme Switcher by azurecurve" widget to any sidebar.', 'azrcrv-ts' ) . '</li>
				<li><strong>' . esc_html__( 'Shortcode', 'azrcrv-ts' ) . '</strong> — ' . esc_html__( 'Embed the switcher anywhere in post or page content using:', 'azrcrv-ts' ) . '<br /><code>[theme_switcher]</code><br />' . esc_html__( 'Optional attributes: display="dropdown" (or "list"), prefix="twenty", with="dark"', 'azrcrv-ts' ) . '</li>
				<li><strong>' . esc_html__( 'Template function', 'azrcrv-ts' ) . '</strong> — ' . esc_html__( 'Call directly from a theme template file:', 'azrcrv-ts' ) . '<br /><code>&lt;?php azc_ts_theme_switcher( \'dropdown\' ); ?&gt;</code></li>
			</ol>
		</td>
	</tr>

	<tr>
		<th scope="row" colspan="2" class="azrcrv-settings-section-heading">
			<h2 class="azrcrv-settings-section-heading">' . esc_html__( 'Styling', 'azrcrv-ts' ) . '</h2>
		</th>
	</tr>

	<tr>
		<td scope="row" colspan="2">
			<p>' . esc_html__( 'The switcher uses namespaced CSS classes that your theme can override. Key classes:', 'azrcrv-ts' ) . '</p>
			<ul>
				<li><code>.azrcrv-ts-switcher</code> — ' . esc_html__( 'outer wrapper (both modes)', 'azrcrv-ts' ) . '</li>
				<li><code>.azrcrv-ts-switcher--dropdown</code> / <code>.azrcrv-ts-switcher--list</code> — ' . esc_html__( 'mode modifier', 'azrcrv-ts' ) . '</li>
				<li><code>.azrcrv-ts-select</code> — ' . esc_html__( 'the &lt;select&gt; element', 'azrcrv-ts' ) . '</li>
				<li><code>.azrcrv-ts-item</code> — ' . esc_html__( 'each list item', 'azrcrv-ts' ) . '</li>
				<li><code>.azrcrv-ts-item--active</code> — ' . esc_html__( 'the currently selected theme', 'azrcrv-ts' ) . '</li>
				<li><code>.azrcrv-ts-link</code> — ' . esc_html__( 'links inside list items', 'azrcrv-ts' ) . '</li>
				<li><code>.azrcrv-ts-submit</code> — ' . esc_html__( 'no-JS fallback submit button', 'azrcrv-ts' ) . '</li>
			</ul>
			<p>' . esc_html__( 'The outer wrapper also carries a data-azrcrv-ts="wrapper" attribute for JavaScript targeting.', 'azrcrv-ts' ) . '</p>
		</td>
	</tr>

</table>';
