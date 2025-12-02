<?php
/**
 * The template to display custom header from the ThemeREX Addons Layouts
 *
 * @package HORIZON
 * @since HORIZON 1.0.06
 */

$horizon_header_css   = '';
$horizon_header_image = get_header_image();
$horizon_header_video = horizon_get_header_video();
if ( ! empty( $horizon_header_image ) && horizon_trx_addons_featured_image_override( is_singular() || horizon_storage_isset( 'blog_archive' ) || is_category() ) ) {
	$horizon_header_image = horizon_get_current_mode_image( $horizon_header_image );
}

$horizon_header_id = horizon_get_custom_header_id();
$horizon_header_meta = get_post_meta( $horizon_header_id, 'trx_addons_options', true );
if ( ! empty( $horizon_header_meta['margin'] ) ) {
	horizon_add_inline_css( sprintf( '.page_content_wrap{padding-top:%s}', esc_attr( horizon_prepare_css_value( $horizon_header_meta['margin'] ) ) ) );
}

?><header class="top_panel top_panel_custom top_panel_custom_<?php echo esc_attr( $horizon_header_id ); ?> top_panel_custom_<?php echo esc_attr( sanitize_title( get_the_title( $horizon_header_id ) ) ); ?>
				<?php
				echo ! empty( $horizon_header_image ) || ! empty( $horizon_header_video )
					? ' with_bg_image'
					: ' without_bg_image';
				if ( '' != $horizon_header_video ) {
					echo ' with_bg_video';
				}
				if ( '' != $horizon_header_image ) {
					echo ' ' . esc_attr( horizon_add_inline_css_class( 'background-image: url(' . esc_url( $horizon_header_image ) . ');' ) );
				}
				if ( is_single() && has_post_thumbnail() ) {
					echo ' with_featured_image';
				}
				if ( horizon_is_on( horizon_get_theme_option( 'header_fullheight' ) ) ) {
					echo ' header_fullheight horizon-full-height';
				}
				$horizon_header_scheme = horizon_get_theme_option( 'header_scheme' );
				if ( ! empty( $horizon_header_scheme ) && ! horizon_is_inherit( $horizon_header_scheme  ) ) {
					echo ' scheme_' . esc_attr( $horizon_header_scheme );
				}
				?>
">
	<?php

	// Background video
	if ( ! empty( $horizon_header_video ) ) {
		get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/header-video' ) );
	}

	// Custom header's layout
	do_action( 'horizon_action_show_layout', $horizon_header_id );

	// Header widgets area
	get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/header-widgets' ) );

	?>
</header>
