<?php
/**
 * The template to display default site footer
 *
 * @package HORIZON
 * @since HORIZON 1.0.10
 */

?>
<footer class="footer_wrap footer_default
<?php
$horizon_footer_scheme = horizon_get_theme_option( 'footer_scheme' );
if ( ! empty( $horizon_footer_scheme ) && ! horizon_is_inherit( $horizon_footer_scheme  ) ) {
	echo ' scheme_' . esc_attr( $horizon_footer_scheme );
}
?>
				">
	<?php

	// Footer widgets area
	get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/footer-widgets' ) );

	// Logo
	get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/footer-logo' ) );

	// Socials
	get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/footer-socials' ) );

	// Copyright area
	get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/footer-copyright' ) );

	?>
</footer><!-- /.footer_wrap -->
