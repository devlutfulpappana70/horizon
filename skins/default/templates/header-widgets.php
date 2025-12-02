<?php
/**
 * The template to display the widgets area in the header
 *
 * @package HORIZON
 * @since HORIZON 1.0
 */

// Header sidebar
$horizon_header_name    = horizon_get_theme_option( 'header_widgets' );
$horizon_header_present = ! horizon_is_off( $horizon_header_name ) && is_active_sidebar( $horizon_header_name );
if ( $horizon_header_present ) {
	horizon_storage_set( 'current_sidebar', 'header' );
	$horizon_header_wide = horizon_get_theme_option( 'header_wide' );
	ob_start();
	if ( is_active_sidebar( $horizon_header_name ) ) {
		dynamic_sidebar( $horizon_header_name );
	}
	$horizon_widgets_output = ob_get_contents();
	ob_end_clean();
	if ( ! empty( $horizon_widgets_output ) ) {
		$horizon_widgets_output = preg_replace( "/<\/aside>[\r\n\s]*<aside/", '</aside><aside', $horizon_widgets_output );
		$horizon_need_columns   = strpos( $horizon_widgets_output, 'columns_wrap' ) === false;
		if ( $horizon_need_columns ) {
			$horizon_columns = max( 0, (int) horizon_get_theme_option( 'header_columns' ) );
			if ( 0 == $horizon_columns ) {
				$horizon_columns = min( 6, max( 1, horizon_tags_count( $horizon_widgets_output, 'aside' ) ) );
			}
			if ( $horizon_columns > 1 ) {
				$horizon_widgets_output = preg_replace( '/<aside([^>]*)class="widget/', '<aside$1class="column-1_' . esc_attr( $horizon_columns ) . ' widget', $horizon_widgets_output );
			} else {
				$horizon_need_columns = false;
			}
		}
		?>
		<div class="header_widgets_wrap widget_area<?php echo ! empty( $horizon_header_wide ) ? ' header_fullwidth' : ' header_boxed'; ?>">
			<?php do_action( 'horizon_action_before_sidebar_wrap', 'header' ); ?>
			<div class="header_widgets_inner widget_area_inner">
				<?php
				if ( ! $horizon_header_wide ) {
					?>
					<div class="content_wrap">
					<?php
				}
				if ( $horizon_need_columns ) {
					?>
					<div class="columns_wrap">
					<?php
				}
				do_action( 'horizon_action_before_sidebar', 'header' );
				horizon_show_layout( $horizon_widgets_output );
				do_action( 'horizon_action_after_sidebar', 'header' );
				if ( $horizon_need_columns ) {
					?>
					</div>	<!-- /.columns_wrap -->
					<?php
				}
				if ( ! $horizon_header_wide ) {
					?>
					</div>	<!-- /.content_wrap -->
					<?php
				}
				?>
			</div>	<!-- /.header_widgets_inner -->
			<?php do_action( 'horizon_action_after_sidebar_wrap', 'header' ); ?>
		</div>	<!-- /.header_widgets_wrap -->
		<?php
	}
}
