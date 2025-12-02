<?php
/**
 * The template to display the site logo in the footer
 *
 * @package HORIZON
 * @since HORIZON 1.0.10
 */

// Logo
if ( horizon_is_on( horizon_get_theme_option( 'logo_in_footer' ) ) ) {
	$horizon_logo_image = horizon_get_logo_image( 'footer' );
	$horizon_logo_text  = get_bloginfo( 'name' );
	if ( ! empty( $horizon_logo_image['logo'] ) || ! empty( $horizon_logo_text ) ) {
		?>
		<div class="footer_logo_wrap">
			<div class="footer_logo_inner">
				<?php
				if ( ! empty( $horizon_logo_image['logo'] ) ) {
					$horizon_attr = horizon_getimagesize( $horizon_logo_image['logo'] );
					echo '<a href="' . esc_url( home_url( '/' ) ) . '">'
							. '<img src="' . esc_url( $horizon_logo_image['logo'] ) . '"'
								. ( ! empty( $horizon_logo_image['logo_retina'] ) ? ' srcset="' . esc_url( $horizon_logo_image['logo_retina'] ) . ' 2x"' : '' )
								. ' class="logo_footer_image"'
								. ' alt="' . esc_attr__( 'Site logo', 'horizon' ) . '"'
								. ( ! empty( $horizon_attr[3] ) ? ' ' . wp_kses_data( $horizon_attr[3] ) : '' )
							. '>'
						. '</a>';
				} elseif ( ! empty( $horizon_logo_text ) ) {
					echo '<h1 class="logo_footer_text">'
							. '<a href="' . esc_url( home_url( '/' ) ) . '">'
								. esc_html( $horizon_logo_text )
							. '</a>'
						. '</h1>';
				}
				?>
			</div>
		</div>
		<?php
	}
}
