<div class="front_page_section front_page_section_testimonials<?php
	$horizon_scheme = horizon_get_theme_option( 'front_page_testimonials_scheme' );
	if ( ! empty( $horizon_scheme ) && ! horizon_is_inherit( $horizon_scheme ) ) {
		echo ' scheme_' . esc_attr( $horizon_scheme );
	}
	echo ' front_page_section_paddings_' . esc_attr( horizon_get_theme_option( 'front_page_testimonials_paddings' ) );
	if ( horizon_get_theme_option( 'front_page_testimonials_stack' ) ) {
		echo ' sc_stack_section_on';
	}
?>"
		<?php
		$horizon_css      = '';
		$horizon_bg_image = horizon_get_theme_option( 'front_page_testimonials_bg_image' );
		if ( ! empty( $horizon_bg_image ) ) {
			$horizon_css .= 'background-image: url(' . esc_url( horizon_get_attachment_url( $horizon_bg_image ) ) . ');';
		}
		if ( ! empty( $horizon_css ) ) {
			echo ' style="' . esc_attr( $horizon_css ) . '"';
		}
		?>
>
<?php
	// Add anchor
	$horizon_anchor_icon = horizon_get_theme_option( 'front_page_testimonials_anchor_icon' );
	$horizon_anchor_text = horizon_get_theme_option( 'front_page_testimonials_anchor_text' );
if ( ( ! empty( $horizon_anchor_icon ) || ! empty( $horizon_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
	echo do_shortcode(
		'[trx_sc_anchor id="front_page_section_testimonials"'
									. ( ! empty( $horizon_anchor_icon ) ? ' icon="' . esc_attr( $horizon_anchor_icon ) . '"' : '' )
									. ( ! empty( $horizon_anchor_text ) ? ' title="' . esc_attr( $horizon_anchor_text ) . '"' : '' )
									. ']'
	);
}
?>
	<div class="front_page_section_inner front_page_section_testimonials_inner
	<?php
	if ( horizon_get_theme_option( 'front_page_testimonials_fullheight' ) ) {
		echo ' horizon-full-height sc_layouts_flex sc_layouts_columns_middle';
	}
	?>
			"
			<?php
			$horizon_css      = '';
			$horizon_bg_mask  = horizon_get_theme_option( 'front_page_testimonials_bg_mask' );
			$horizon_bg_color_type = horizon_get_theme_option( 'front_page_testimonials_bg_color_type' );
			if ( 'custom' == $horizon_bg_color_type ) {
				$horizon_bg_color = horizon_get_theme_option( 'front_page_testimonials_bg_color' );
			} elseif ( 'scheme_bg_color' == $horizon_bg_color_type ) {
				$horizon_bg_color = horizon_get_scheme_color( 'bg_color', $horizon_scheme );
			} else {
				$horizon_bg_color = '';
			}
			if ( ! empty( $horizon_bg_color ) && $horizon_bg_mask > 0 ) {
				$horizon_css .= 'background-color: ' . esc_attr(
					1 == $horizon_bg_mask ? $horizon_bg_color : horizon_hex2rgba( $horizon_bg_color, $horizon_bg_mask )
				) . ';';
			}
			if ( ! empty( $horizon_css ) ) {
				echo ' style="' . esc_attr( $horizon_css ) . '"';
			}
			?>
	>
		<div class="front_page_section_content_wrap front_page_section_testimonials_content_wrap content_wrap">
			<?php
			// Caption
			$horizon_caption = horizon_get_theme_option( 'front_page_testimonials_caption' );
			if ( ! empty( $horizon_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<h2 class="front_page_section_caption front_page_section_testimonials_caption front_page_block_<?php echo ! empty( $horizon_caption ) ? 'filled' : 'empty'; ?>"><?php echo wp_kses( $horizon_caption, 'horizon_kses_content' ); ?></h2>
				<?php
			}

			// Description (text)
			$horizon_description = horizon_get_theme_option( 'front_page_testimonials_description' );
			if ( ! empty( $horizon_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<div class="front_page_section_description front_page_section_testimonials_description front_page_block_<?php echo ! empty( $horizon_description ) ? 'filled' : 'empty'; ?>"><?php echo wp_kses( wpautop( $horizon_description ), 'horizon_kses_content' ); ?></div>
				<?php
			}

			// Content (widgets)
			?>
			<div class="front_page_section_output front_page_section_testimonials_output">
				<?php
				if ( is_active_sidebar( 'front_page_testimonials_widgets' ) ) {
					dynamic_sidebar( 'front_page_testimonials_widgets' );
				} elseif ( current_user_can( 'edit_theme_options' ) ) {
					if ( ! horizon_exists_trx_addons() ) {
						horizon_customizer_need_trx_addons_message();
					} else {
						horizon_customizer_need_widgets_message( 'front_page_testimonials_caption', 'ThemeREX Addons - Testimonials' );
					}
				}
				?>
			</div>
		</div>
	</div>
</div>
