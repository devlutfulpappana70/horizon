<div class="front_page_section front_page_section_about<?php
	$horizon_scheme = horizon_get_theme_option( 'front_page_about_scheme' );
	if ( ! empty( $horizon_scheme ) && ! horizon_is_inherit( $horizon_scheme ) ) {
		echo ' scheme_' . esc_attr( $horizon_scheme );
	}
	echo ' front_page_section_paddings_' . esc_attr( horizon_get_theme_option( 'front_page_about_paddings' ) );
	if ( horizon_get_theme_option( 'front_page_about_stack' ) ) {
		echo ' sc_stack_section_on';
	}
?>"
		<?php
		$horizon_css      = '';
		$horizon_bg_image = horizon_get_theme_option( 'front_page_about_bg_image' );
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
	$horizon_anchor_icon = horizon_get_theme_option( 'front_page_about_anchor_icon' );
	$horizon_anchor_text = horizon_get_theme_option( 'front_page_about_anchor_text' );
if ( ( ! empty( $horizon_anchor_icon ) || ! empty( $horizon_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
	echo do_shortcode(
		'[trx_sc_anchor id="front_page_section_about"'
									. ( ! empty( $horizon_anchor_icon ) ? ' icon="' . esc_attr( $horizon_anchor_icon ) . '"' : '' )
									. ( ! empty( $horizon_anchor_text ) ? ' title="' . esc_attr( $horizon_anchor_text ) . '"' : '' )
									. ']'
	);
}
?>
	<div class="front_page_section_inner front_page_section_about_inner
	<?php
	if ( horizon_get_theme_option( 'front_page_about_fullheight' ) ) {
		echo ' horizon-full-height sc_layouts_flex sc_layouts_columns_middle';
	}
	?>
			"
			<?php
			$horizon_css           = '';
			$horizon_bg_mask       = horizon_get_theme_option( 'front_page_about_bg_mask' );
			$horizon_bg_color_type = horizon_get_theme_option( 'front_page_about_bg_color_type' );
			if ( 'custom' == $horizon_bg_color_type ) {
				$horizon_bg_color = horizon_get_theme_option( 'front_page_about_bg_color' );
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
		<div class="front_page_section_content_wrap front_page_section_about_content_wrap content_wrap">
			<?php
			// Caption
			$horizon_caption = horizon_get_theme_option( 'front_page_about_caption' );
			if ( ! empty( $horizon_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<h2 class="front_page_section_caption front_page_section_about_caption front_page_block_<?php echo ! empty( $horizon_caption ) ? 'filled' : 'empty'; ?>"><?php echo wp_kses( $horizon_caption, 'horizon_kses_content' ); ?></h2>
				<?php
			}

			// Description (text)
			$horizon_description = horizon_get_theme_option( 'front_page_about_description' );
			if ( ! empty( $horizon_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<div class="front_page_section_description front_page_section_about_description front_page_block_<?php echo ! empty( $horizon_description ) ? 'filled' : 'empty'; ?>"><?php echo wp_kses( wpautop( $horizon_description ), 'horizon_kses_content' ); ?></div>
				<?php
			}

			// Content
			$horizon_content = horizon_get_theme_option( 'front_page_about_content' );
			if ( ! empty( $horizon_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<div class="front_page_section_content front_page_section_about_content front_page_block_<?php echo ! empty( $horizon_content ) ? 'filled' : 'empty'; ?>">
					<?php
					$horizon_page_content_mask = '%%CONTENT%%';
					if ( strpos( $horizon_content, $horizon_page_content_mask ) !== false ) {
						$horizon_content = preg_replace(
							'/(\<p\>\s*)?' . $horizon_page_content_mask . '(\s*\<\/p\>)/i',
							sprintf(
								'<div class="front_page_section_about_source">%s</div>',
								apply_filters( 'the_content', get_the_content() )
							),
							$horizon_content
						);
					}
					horizon_show_layout( $horizon_content );
					?>
				</div>
				<?php
			}
			?>
		</div>
	</div>
</div>
