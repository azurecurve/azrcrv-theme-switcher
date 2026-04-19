<?php
/**
 * Widget registration and class definition.
 */

namespace azurecurve\ThemeSwitcher;

/**
 * Register the Theme Switcher widget.
 *
 * @since 1.0.0
 */
function register_widget(): void {
	\register_widget( ThemeSwitcherWidget::class );
}

/**
 * Theme Switcher classic widget.
 *
 * @since 1.0.0
 */
class ThemeSwitcherWidget extends \WP_Widget {

	/**
	 * Register widget with WordPress.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		parent::__construct(
			'azrcrv-ts',
			'Theme Switcher by azurecurve',
			array( 'description' => esc_html__( 'A widget with options for switching themes.', 'azrcrv-ts' ) )
		);
	}

	/**
	 * Output the widget on the front end.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args     Display arguments.
	 * @param array $instance Saved widget settings.
	 */
	public function widget( $args, $instance ): void {
		enqueue_frontend_styles();
		enqueue_frontend_scripts();

		$title = empty( $instance['title'] ) ? '' : esc_html( $instance['title'] );

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $title ) {
			echo $args['before_title'] . $title . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo get_switcher_markup( $instance['displaytype'] ?? '', $instance ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Save widget settings.
	 *
	 * @since 1.0.0
	 *
	 * @param array $new_instance New settings.
	 * @param array $old_instance Previous settings.
	 * @return array Sanitised settings.
	 */
	public function update( $new_instance, $old_instance ): array {
		return array(
			'title'       => sanitize_text_field( $new_instance['title'] ?? '' ),
			'displaytype' => in_array( $new_instance['displaytype'] ?? '', array( 'list', 'dropdown' ), true )
				? $new_instance['displaytype']
				: 'dropdown',
			'prefix'      => sanitize_text_field( $new_instance['prefix'] ?? '' ),
			'with'        => sanitize_text_field( $new_instance['with'] ?? '' ),
		);
	}

	/**
	 * Render the widget settings form in the admin.
	 *
	 * @since 1.0.0
	 *
	 * @param array $instance Current settings.
	 */
	public function form( $instance ): void {
		$type   = $instance['displaytype'] ?? 'dropdown';
		$title  = $instance['title']       ?? '';
		$prefix = $instance['prefix']      ?? '';
		$with   = $instance['with']        ?? '';
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
				<?php esc_html_e( 'Title:', 'azrcrv-ts' ); ?>
				<input type="text"
					name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>"
					id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
					value="<?php echo esc_attr( $title ); ?>" />
			</label>
		</p>
		<p><label><?php esc_html_e( 'Display themes as:', 'azrcrv-ts' ); ?></label></p>
		<p>
			<span>
				<input type="radio"
					name="<?php echo esc_attr( $this->get_field_name( 'displaytype' ) ); ?>"
					value="list"
					<?php checked( 'list', $type ); ?> />
				<?php esc_html_e( 'List', 'azrcrv-ts' ); ?>
			</span>
			&nbsp;
			<span>
				<input type="radio"
					name="<?php echo esc_attr( $this->get_field_name( 'displaytype' ) ); ?>"
					value="dropdown"
					<?php checked( 'dropdown', $type ); ?> />
				<?php esc_html_e( 'Dropdown', 'azrcrv-ts' ); ?>
			</span>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'prefix' ) ); ?>">
				<?php esc_html_e( 'Ignore themes with prefix:', 'azrcrv-ts' ); ?>
				<input type="text"
					name="<?php echo esc_attr( $this->get_field_name( 'prefix' ) ); ?>"
					id="<?php echo esc_attr( $this->get_field_id( 'prefix' ) ); ?>"
					value="<?php echo esc_attr( $prefix ); ?>" />
			</label>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'with' ) ); ?>">
				<?php esc_html_e( 'Only include themes containing:', 'azrcrv-ts' ); ?>
				<input type="text"
					name="<?php echo esc_attr( $this->get_field_name( 'with' ) ); ?>"
					id="<?php echo esc_attr( $this->get_field_id( 'with' ) ); ?>"
					value="<?php echo esc_attr( $with ); ?>" />
			</label>
		</p>
		<?php
	}
}
