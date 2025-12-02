<?php
/**
 * The template to display default site footer
 *
 * @package HORIZON
 * @since HORIZON 1.0.10
 */

$horizon_footer_id = horizon_get_custom_footer_id();
$horizon_footer_meta = get_post_meta( $horizon_footer_id, 'trx_addons_options', true );
if ( ! empty( $horizon_footer_meta['margin'] ) ) {
	horizon_add_inline_css( sprintf( '.page_content_wrap{padding-bottom:%s}', esc_attr( horizon_prepare_css_value( $horizon_footer_meta['margin'] ) ) ) );
}
?>
<footer class="footer_wrap footer_custom footer_custom_<?php echo esc_attr( $horizon_footer_id ); ?> footer_custom_<?php echo esc_attr( sanitize_title( get_the_title( $horizon_footer_id ) ) ); ?>
						<?php
						$horizon_footer_scheme = horizon_get_theme_option( 'footer_scheme' );
						if ( ! empty( $horizon_footer_scheme ) && ! horizon_is_inherit( $horizon_footer_scheme  ) ) {
							echo ' scheme_' . esc_attr( $horizon_footer_scheme );
						}
						?>
						">
	<?php
	// Custom footer's layout
	do_action( 'horizon_action_show_layout', $horizon_footer_id );
	?>
</footer><!-- /.footer_wrap -->
