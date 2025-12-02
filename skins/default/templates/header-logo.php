<?php
/**
 * The template to display the logo or the site name and the slogan in the Header
 *
 * @package HORIZON
 * @since HORIZON 1.0
 */

$horizon_args = get_query_var( 'horizon_logo_args' );

// Site logo
$horizon_logo_type   = isset( $horizon_args['type'] ) ? $horizon_args['type'] : '';
$horizon_logo_image  = horizon_get_logo_image( $horizon_logo_type );
$horizon_logo_text   = horizon_is_on( horizon_get_theme_option( 'logo_text' ) ) ? get_bloginfo( 'name' ) : '';
$horizon_logo_slogan = get_bloginfo( 'description', 'display' );
if ( ! empty( $horizon_logo_image['logo'] ) || ! empty( $horizon_logo_text ) ) {
	?><a class="sc_layouts_logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php
		if ( ! empty( $horizon_logo_image['logo'] ) ) {
			if ( empty( $horizon_logo_type ) && function_exists( 'the_custom_logo' ) && is_numeric($horizon_logo_image['logo']) && (int) $horizon_logo_image['logo'] > 0 ) {
				the_custom_logo();
			} else {
				$horizon_attr = horizon_getimagesize( $horizon_logo_image['logo'] );
				echo '<img src="' . esc_url( $horizon_logo_image['logo'] ) . '"'
						. ( ! empty( $horizon_logo_image['logo_retina'] ) ? ' srcset="' . esc_url( $horizon_logo_image['logo_retina'] ) . ' 2x"' : '' )
						. ' alt="' . esc_attr( $horizon_logo_text ) . '"'
						. ( ! empty( $horizon_attr[3] ) ? ' ' . wp_kses_data( $horizon_attr[3] ) : '' )
						. '>';
			}
		} else {
			horizon_show_layout( horizon_prepare_macros( $horizon_logo_text ), '<span class="logo_text">', '</span>' );
			horizon_show_layout( horizon_prepare_macros( $horizon_logo_slogan ), '<span class="logo_slogan">', '</span>' );
		}
		?>
	</a>
	<?php
}
