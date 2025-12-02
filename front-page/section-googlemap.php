<div class="front_page_section front_page_section_googlemap<?php
	$horizon_scheme = horizon_get_theme_option( 'front_page_googlemap_scheme' );
	if ( ! empty( $horizon_scheme ) && ! horizon_is_inherit( $horizon_scheme ) ) {
		echo ' scheme_' . esc_attr( $horizon_scheme );
	}
	echo ' front_page_section_paddings_' . esc_attr( horizon_get_theme_option( 'front_page_googlemap_paddings' ) );
	if ( horizon_get_theme_option( 'front_page_googlemap_stack' ) ) {
		echo ' sc_stack_section_on';
	}
?>"
		<?php
		$horizon_css      = '';
		$horizon_bg_image = horizon_get_theme_option( 'front_page_googlemap_bg_image' );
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
	$horizon_anchor_icon = horizon_get_theme_option( 'front_page_googlemap_anchor_icon' );
	$horizon_anchor_text = horizon_get_theme_option( 'front_page_googlemap_anchor_text' );
if ( ( ! empty( $horizon_anchor_icon ) || ! empty( $horizon_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
	echo do_shortcode(
		'[trx_sc_anchor id="front_page_section_googlemap"'
									. ( ! empty( $horizon_anchor_icon ) ? ' icon="' . esc_attr( $horizon_anchor_icon ) . '"' : '' )
									. ( ! empty( $horizon_anchor_text ) ? ' title="' . esc_attr( $horizon_anchor_text ) . '"' : '' )
									. ']'
	);
}
?>
	<div class="front_page_section_inner front_page_section_googlemap_inner
		<?php
		$horizon_layout = horizon_get_theme_option( 'front_page_googlemap_layout' );
		echo ' front_page_section_layout_' . esc_attr( $horizon_layout );
		if ( horizon_get_theme_option( 'front_page_googlemap_fullheight' ) ) {
			echo ' horizon-full-height sc_layouts_flex sc_layouts_columns_middle';
		}
		?>
		"
			<?php
			$horizon_css      = '';
			$horizon_bg_mask  = horizon_get_theme_option( 'front_page_googlemap_bg_mask' );
			$horizon_bg_color_type = horizon_get_theme_option( 'front_page_googlemap_bg_color_type' );
			if ( 'custom' == $horizon_bg_color_type ) {
				$horizon_bg_color = horizon_get_theme_option( 'front_page_googlemap_bg_color' );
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
		<div class="front_page_section_content_wrap front_page_section_googlemap_content_wrap
		<?php
		if ( 'fullwidth' != $horizon_layout ) {
			echo ' content_wrap';
		}
		?>
		">
			<?php
			// Content wrap with title and description
			$horizon_caption     = horizon_get_theme_option( 'front_page_googlemap_caption' );
			$horizon_description = horizon_get_theme_option( 'front_page_googlemap_description' );
			if ( ! empty( $horizon_caption ) || ! empty( $horizon_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				if ( 'fullwidth' == $horizon_layout ) {
					?>
					<div class="content_wrap">
					<?php
				}
					// Caption
				if ( ! empty( $horizon_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					?>
					<h2 class="front_page_section_caption front_page_section_googlemap_caption front_page_block_<?php echo ! empty( $horizon_caption ) ? 'filled' : 'empty'; ?>">
					<?php
					echo wp_kses( $horizon_caption, 'horizon_kses_content' );
					?>
					</h2>
					<?php
				}

					// Description (text)
				if ( ! empty( $horizon_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					?>
					<div class="front_page_section_description front_page_section_googlemap_description front_page_block_<?php echo ! empty( $horizon_description ) ? 'filled' : 'empty'; ?>">
					<?php
					echo wp_kses( wpautop( $horizon_description ), 'horizon_kses_content' );
					?>
					</div>
					<?php
				}
				if ( 'fullwidth' == $horizon_layout ) {
					?>
					</div>
					<?php
				}
			}

			// Content (text)
			$horizon_content = horizon_get_theme_option( 'front_page_googlemap_content' );
			if ( ! empty( $horizon_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				if ( 'columns' == $horizon_layout ) {
					?>
					<div class="front_page_section_columns front_page_section_googlemap_columns columns_wrap">
						<div class="column-1_3">
					<?php
				} elseif ( 'fullwidth' == $horizon_layout ) {
					?>
					<div class="content_wrap">
					<?php
				}

				?>
				<div class="front_page_section_content front_page_section_googlemap_content front_page_block_<?php echo ! empty( $horizon_content ) ? 'filled' : 'empty'; ?>">
				<?php
					echo wp_kses( $horizon_content, 'horizon_kses_content' );
				?>
				</div>
				<?php

				if ( 'columns' == $horizon_layout ) {
					?>
					</div><div class="column-2_3">
					<?php
				} elseif ( 'fullwidth' == $horizon_layout ) {
					?>
					</div>
					<?php
				}
			}

			// Widgets output
			?>
			<div class="front_page_section_output front_page_section_googlemap_output">
				<?php
				if ( is_active_sidebar( 'front_page_googlemap_widgets' ) ) {
					dynamic_sidebar( 'front_page_googlemap_widgets' );
				} elseif ( current_user_can( 'edit_theme_options' ) ) {
					if ( ! horizon_exists_trx_addons() ) {
						horizon_customizer_need_trx_addons_message();
					} else {
						horizon_customizer_need_widgets_message( 'front_page_googlemap_caption', 'ThemeREX Addons - Google map' );
					}
				}
				?>
			</div>
			<?php

			if ( 'columns' == $horizon_layout && ( ! empty( $horizon_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) ) {
				?>
				</div></div>
				<?php
			}
			?>
		</div>
	</div>
</div>
