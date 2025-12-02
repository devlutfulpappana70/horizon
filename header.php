<?php
/**
 * The Header: Logo and main menu
 *
 * @package HORIZON
 * @since HORIZON 1.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js<?php
	// Class scheme_xxx need in the <html> as context for the <body>!
	echo ' scheme_' . esc_attr( horizon_get_theme_option( 'color_scheme' ) );
?>">

<head>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

	<?php
	if ( function_exists( 'wp_body_open' ) ) {
		wp_body_open();
	} else {
		do_action( 'wp_body_open' );
	}
	do_action( 'horizon_action_before_body' );
	?>

	<div class="<?php echo esc_attr( apply_filters( 'horizon_filter_body_wrap_class', 'body_wrap' ) ); ?>" <?php do_action('horizon_action_body_wrap_attributes'); ?>>

		<?php do_action( 'horizon_action_before_page_wrap' ); ?>

		<div class="<?php echo esc_attr( apply_filters( 'horizon_filter_page_wrap_class', 'page_wrap' ) ); ?>" <?php do_action('horizon_action_page_wrap_attributes'); ?>>

			<?php do_action( 'horizon_action_page_wrap_start' ); ?>

			<?php
			$horizon_full_post_loading = ( horizon_is_singular( 'post' ) || horizon_is_singular( 'attachment' ) ) && horizon_get_value_gp( 'action' ) == 'full_post_loading';
			$horizon_prev_post_loading = ( horizon_is_singular( 'post' ) || horizon_is_singular( 'attachment' ) ) && horizon_get_value_gp( 'action' ) == 'prev_post_loading';

			// Don't display the header elements while actions 'full_post_loading' and 'prev_post_loading'
			if ( ! $horizon_full_post_loading && ! $horizon_prev_post_loading ) {

				// Short links to fast access to the content, sidebar and footer from the keyboard
				?>
				<a class="horizon_skip_link skip_to_content_link" href="#content_skip_link_anchor" tabindex="<?php echo esc_attr( apply_filters( 'horizon_filter_skip_links_tabindex', 1 ) ); ?>"><?php esc_html_e( "Skip to content", 'horizon' ); ?></a>
				<?php if ( horizon_sidebar_present() ) { ?>
				<a class="horizon_skip_link skip_to_sidebar_link" href="#sidebar_skip_link_anchor" tabindex="<?php echo esc_attr( apply_filters( 'horizon_filter_skip_links_tabindex', 1 ) ); ?>"><?php esc_html_e( "Skip to sidebar", 'horizon' ); ?></a>
				<?php } ?>
				<a class="horizon_skip_link skip_to_footer_link" href="#footer_skip_link_anchor" tabindex="<?php echo esc_attr( apply_filters( 'horizon_filter_skip_links_tabindex', 1 ) ); ?>"><?php esc_html_e( "Skip to footer", 'horizon' ); ?></a>

				<?php
				do_action( 'horizon_action_before_header' );

				// Header
				$horizon_header_type = horizon_get_theme_option( 'header_type' );
				if ( 'custom' == $horizon_header_type && ! horizon_is_layouts_available() ) {
					$horizon_header_type = 'default';
				}
				get_template_part( apply_filters( 'horizon_filter_get_template_part', "templates/header-" . sanitize_file_name( $horizon_header_type ) ) );

				// Side menu
				if ( in_array( horizon_get_theme_option( 'menu_side' ), array( 'left', 'right' ) ) ) {
					get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/header-navi-side' ) );
				}

				// Mobile menu
				get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/header-navi-mobile' ) );

				do_action( 'horizon_action_after_header' );

			}
			?>

			<?php do_action( 'horizon_action_before_page_content_wrap' ); ?>

			<div class="page_content_wrap<?php
				if ( horizon_is_off( horizon_get_theme_option( 'remove_margins' ) ) ) {
					if ( empty( $horizon_header_type ) ) {
						$horizon_header_type = horizon_get_theme_option( 'header_type' );
					}
					if ( 'custom' == $horizon_header_type && horizon_is_layouts_available() ) {
						$horizon_header_id = horizon_get_custom_header_id();
						if ( $horizon_header_id > 0 ) {
							$horizon_header_meta = horizon_get_custom_layout_meta( $horizon_header_id );
							if ( ! empty( $horizon_header_meta['margin'] ) ) {
								?> page_content_wrap_custom_header_margin<?php
							}
						}
					}
					$horizon_footer_type = horizon_get_theme_option( 'footer_type' );
					if ( 'custom' == $horizon_footer_type && horizon_is_layouts_available() ) {
						$horizon_footer_id = horizon_get_custom_footer_id();
						if ( $horizon_footer_id ) {
							$horizon_footer_meta = horizon_get_custom_layout_meta( $horizon_footer_id );
							if ( ! empty( $horizon_footer_meta['margin'] ) ) {
								?> page_content_wrap_custom_footer_margin<?php
							}
						}
					}
				}
				do_action( 'horizon_action_page_content_wrap_class', $horizon_prev_post_loading );
				?>"<?php
				if ( apply_filters( 'horizon_filter_is_prev_post_loading', $horizon_prev_post_loading ) ) {
					?> data-single-style="<?php echo esc_attr( horizon_get_theme_option( 'single_style' ) ); ?>"<?php
				}
				do_action( 'horizon_action_page_content_wrap_data', $horizon_prev_post_loading );
			?>>
				<?php
				do_action( 'horizon_action_page_content_wrap', $horizon_full_post_loading || $horizon_prev_post_loading );

				// Single posts banner
				if ( apply_filters( 'horizon_filter_single_post_header', horizon_is_singular( 'post' ) || horizon_is_singular( 'attachment' ) ) ) {
					if ( $horizon_prev_post_loading ) {
						if ( horizon_get_theme_option( 'posts_navigation_scroll_which_block' ) != 'article' ) {
							do_action( 'horizon_action_between_posts' );
						}
					}
					// Single post thumbnail and title
					$horizon_path = apply_filters( 'horizon_filter_get_template_part', 'templates/single-styles/' . horizon_get_theme_option( 'single_style' ) );
					if ( horizon_get_file_dir( $horizon_path . '.php' ) != '' ) {
						get_template_part( $horizon_path );
					}
				}

				// Widgets area above page
				$horizon_body_style   = horizon_get_theme_option( 'body_style' );
				$horizon_widgets_name = horizon_get_theme_option( 'widgets_above_page' );
				$horizon_show_widgets = ! horizon_is_off( $horizon_widgets_name ) && is_active_sidebar( $horizon_widgets_name );
				if ( $horizon_show_widgets ) {
					if ( 'fullscreen' != $horizon_body_style ) {
						?>
						<div class="content_wrap">
							<?php
					}
					horizon_create_widgets_area( 'widgets_above_page' );
					if ( 'fullscreen' != $horizon_body_style ) {
						?>
						</div>
						<?php
					}
				}

				// Content area
				do_action( 'horizon_action_before_content_wrap' );
				?>
				<div class="content_wrap<?php echo 'fullscreen' == $horizon_body_style ? '_fullscreen' : ''; ?>">

					<?php do_action( 'horizon_action_content_wrap_start' ); ?>

					<div class="content">
						<?php
						do_action( 'horizon_action_page_content_start' );

						// Skip link anchor to fast access to the content from keyboard
						?>
						<a id="content_skip_link_anchor" class="horizon_skip_link_anchor" href="#"></a>
						<?php
						// Single posts banner between prev/next posts
						if ( ( horizon_is_singular( 'post' ) || horizon_is_singular( 'attachment' ) )
							&& $horizon_prev_post_loading 
							&& horizon_get_theme_option( 'posts_navigation_scroll_which_block' ) == 'article'
						) {
							do_action( 'horizon_action_between_posts' );
						}

						// Widgets area above content
						horizon_create_widgets_area( 'widgets_above_content' );

						do_action( 'horizon_action_page_content_start_text' );
