/**
 * Theme Switcher — admin JavaScript.
 *
 * Plugin-specific admin enhancements. Extended as needed.
 *
 * @since 2.0.0
 */
( function ( $ ) {
	'use strict';

	$( function () {
		// Disable the "Administrators only" checkbox when "Logged-in only" is unchecked,
		// since admins-only implies logged-in.
		var $loggedIn = $( '#restrict-to-logged-in' );
		var $admins   = $( '#restrict-to-admins' );

		function syncAdminsCheckbox() {
			if ( ! $loggedIn.is( ':checked' ) ) {
				$admins.prop( 'checked', false ).prop( 'disabled', false );
			}
		}

		$loggedIn.on( 'change', syncAdminsCheckbox );
		syncAdminsCheckbox();

		// Show/hide the reset label field depending on show-reset checkbox.
		var $showReset  = $( '#show-reset' );
		var $resetLabel = $( '#reset-label' ).closest( 'tr' );

		function syncResetLabel() {
			if ( $showReset.is( ':checked' ) ) {
				$resetLabel.show();
			} else {
				$resetLabel.hide();
			}
		}

		$showReset.on( 'change', syncResetLabel );
		syncResetLabel();
	} );

}( jQuery ) );
