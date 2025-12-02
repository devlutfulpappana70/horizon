<?php
/**
 * The template to display default site header
 *
 * @package HORIZON
 * @since HORIZON 1.0
 */

$horizon_header_css   = '';
$horizon_header_image = get_header_image();
$horizon_header_video = horizon_get_header_video();
if ( ! empty( $horizon_header_image ) && horizon_trx_addons_featured_image_override( is_singular() || horizon_storage_isset( 'blog_archive' ) || is_category() ) ) {
	$horizon_header_image = horizon_get_current_mode_image( $horizon_header_image );
}

?><header class="top_panel top_panel_default
	<?php
	echo ! empty( $horizon_header_image ) || ! empty( $horizon_header_video ) ? ' with_bg_image' : ' without_bg_image';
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

	// Main menu
	get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/header-navi' ) );

	// Mobile header
	if ( horizon_is_on( horizon_get_theme_option( 'header_mobile_enabled' ) ) ) {
		get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/header-mobile' ) );
	}

	// Page title and breadcrumbs area
	if ( ! is_single() ) {
		get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/header-title' ) );
	}

	// Header widgets area
	get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/header-widgets' ) );
	?>
</header>
