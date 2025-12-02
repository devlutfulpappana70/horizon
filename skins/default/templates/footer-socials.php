<?php
/**
 * The template to display the socials in the footer
 *
 * @package HORIZON
 * @since HORIZON 1.0.10
 */


// Socials
if ( horizon_is_on( horizon_get_theme_option( 'socials_in_footer' ) ) ) {
	$horizon_output = horizon_get_socials_links();
	if ( '' != $horizon_output ) {
		?>
		<div class="footer_socials_wrap socials_wrap">
			<div class="footer_socials_inner">
				<?php horizon_show_layout( $horizon_output ); ?>
			</div>
		</div>
		<?php
	}
}
