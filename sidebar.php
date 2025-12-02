<?php
/**
 * The Sidebar containing the main widget areas.
 *
 * @package HORIZON
 * @since HORIZON 1.0
 */

if ( horizon_sidebar_present() ) {
	
	$horizon_sidebar_type = horizon_get_theme_option( 'sidebar_type' );
	if ( 'custom' == $horizon_sidebar_type && ! horizon_is_layouts_available() ) {
		$horizon_sidebar_type = 'default';
	}
	
	// Catch output to the buffer
	ob_start();
	if ( 'default' == $horizon_sidebar_type ) {
		// Default sidebar with widgets
		$horizon_sidebar_name = horizon_get_theme_option( 'sidebar_widgets' );
		horizon_storage_set( 'current_sidebar', 'sidebar' );
		if ( is_active_sidebar( $horizon_sidebar_name ) ) {
			dynamic_sidebar( $horizon_sidebar_name );
		}
	} else {
		// Custom sidebar from Layouts Builder
		$horizon_sidebar_id = horizon_get_custom_sidebar_id();
		do_action( 'horizon_action_show_layout', $horizon_sidebar_id );
	}
	$horizon_out = trim( ob_get_contents() );
	ob_end_clean();
	
	// If any html is present - display it
	if ( ! empty( $horizon_out ) ) {
		$horizon_sidebar_position    = horizon_get_theme_option( 'sidebar_position' );
		$horizon_sidebar_position_ss = horizon_get_theme_option( 'sidebar_position_ss' );
		?>
		<div class="sidebar widget_area
			<?php
			echo ' ' . esc_attr( $horizon_sidebar_position );
			echo ' sidebar_' . esc_attr( $horizon_sidebar_position_ss );
			echo ' sidebar_' . esc_attr( $horizon_sidebar_type );

			$horizon_sidebar_scheme = apply_filters( 'horizon_filter_sidebar_scheme', horizon_get_theme_option( 'sidebar_scheme' ) );
			if ( ! empty( $horizon_sidebar_scheme ) && ! horizon_is_inherit( $horizon_sidebar_scheme ) && 'custom' != $horizon_sidebar_type ) {
				echo ' scheme_' . esc_attr( $horizon_sidebar_scheme );
			}
			?>
		" role="complementary">
			<?php

			// Skip link anchor to fast access to the sidebar from keyboard
			?>
			<a id="sidebar_skip_link_anchor" class="horizon_skip_link_anchor" href="#"></a>
			<?php

			do_action( 'horizon_action_before_sidebar_wrap', 'sidebar' );

			// Button to show/hide sidebar on mobile
			if ( in_array( $horizon_sidebar_position_ss, array( 'above', 'float' ) ) ) {
				$horizon_title = apply_filters( 'horizon_filter_sidebar_control_title', 'float' == $horizon_sidebar_position_ss ? esc_html__( 'Show Sidebar', 'horizon' ) : '' );
				$horizon_text  = apply_filters( 'horizon_filter_sidebar_control_text', 'above' == $horizon_sidebar_position_ss ? esc_html__( 'Show Sidebar', 'horizon' ) : '' );
				?>
				<a href="#" class="sidebar_control" title="<?php echo esc_attr( $horizon_title ); ?>"><?php echo esc_html( $horizon_text ); ?></a>
				<?php
			}
			?>
			<div class="sidebar_inner">
				<?php
				do_action( 'horizon_action_before_sidebar', 'sidebar' );
				horizon_show_layout( preg_replace( "/<\/aside>[\r\n\s]*<aside/", '</aside><aside', $horizon_out ) );
				do_action( 'horizon_action_after_sidebar', 'sidebar' );
				?>
			</div>
			<?php

			do_action( 'horizon_action_after_sidebar_wrap', 'sidebar' );

			?>
		</div>
		<div class="clearfix"></div>
		<?php
	}
}
