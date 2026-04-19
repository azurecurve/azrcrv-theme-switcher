<?php

// includes/functions-compat.php

/**
 * Backwards-compatible public template function (global namespace).
 *
 * @since 1.0.0
 * @param string $type 'dropdown' or 'list'.
 */
function azc_ts_theme_switcher( string $type = 'list' ): void {
    echo \azurecurve\ThemeSwitcher\get_switcher_markup( $type ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}