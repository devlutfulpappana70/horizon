<?php
$horizon_woocommerce_sc = horizon_get_theme_option( 'front_page_woocommerce_products' );
if ( ! empty( $horizon_woocommerce_sc ) ) {
	?><div class="front_page_section front_page_section_woocommerce<?php
		$horizon_scheme = horizon_get_theme_option( 'front_page_woocommerce_scheme' );
		if ( ! empty( $horizon_scheme ) && ! horizon_is_inherit( $horizon_scheme ) ) {
			echo ' scheme_' . esc_attr( $horizon_scheme );
		}
		echo ' front_page_section_paddings_' . esc_attr( horizon_get_theme_option( 'front_page_woocommerce_paddings' ) );
		if ( horizon_get_theme_option( 'front_page_woocommerce_stack' ) ) {
			echo ' sc_stack_section_on';
		}
	?>"
			<?php
			$horizon_css      = '';
			$horizon_bg_image = horizon_get_theme_option( 'front_page_woocommerce_bg_image' );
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
		$horizon_anchor_icon = horizon_get_theme_option( 'front_page_woocommerce_anchor_icon' );
		$horizon_anchor_text = horizon_get_theme_option( 'front_page_woocommerce_anchor_text' );
		if ( ( ! empty( $horizon_anchor_icon ) || ! empty( $horizon_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
			echo do_shortcode(
				'[trx_sc_anchor id="front_page_section_woocommerce"'
											. ( ! empty( $horizon_anchor_icon ) ? ' icon="' . esc_attr( $horizon_anchor_icon ) . '"' : '' )
											. ( ! empty( $horizon_anchor_text ) ? ' title="' . esc_attr( $horizon_anchor_text ) . '"' : '' )
											. ']'
			);
		}
	?>
		<div class="front_page_section_inner front_page_section_woocommerce_inner
			<?php
			if ( horizon_get_theme_option( 'front_page_woocommerce_fullheight' ) ) {
				echo ' horizon-full-height sc_layouts_flex sc_layouts_columns_middle';
			}
			?>
				"
				<?php
				$horizon_css      = '';
				$horizon_bg_mask  = horizon_get_theme_option( 'front_page_woocommerce_bg_mask' );
				$horizon_bg_color_type = horizon_get_theme_option( 'front_page_woocommerce_bg_color_type' );
				if ( 'custom' == $horizon_bg_color_type ) {
					$horizon_bg_color = horizon_get_theme_option( 'front_page_woocommerce_bg_color' );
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
			<div class="front_page_section_content_wrap front_page_section_woocommerce_content_wrap content_wrap woocommerce">
				<?php
				// Content wrap with title and description
				$horizon_caption     = horizon_get_theme_option( 'front_page_woocommerce_caption' );
				$horizon_description = horizon_get_theme_option( 'front_page_woocommerce_description' );
				if ( ! empty( $horizon_caption ) || ! empty( $horizon_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					// Caption
					if ( ! empty( $horizon_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
						?>
						<h2 class="front_page_section_caption front_page_section_woocommerce_caption front_page_block_<?php echo ! empty( $horizon_caption ) ? 'filled' : 'empty'; ?>">
						<?php
							echo wp_kses( $horizon_caption, 'horizon_kses_content' );
						?>
						</h2>
						<?php
					}

					// Description (text)
					if ( ! empty( $horizon_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
						?>
						<div class="front_page_section_description front_page_section_woocommerce_description front_page_block_<?php echo ! empty( $horizon_description ) ? 'filled' : 'empty'; ?>">
						<?php
							echo wp_kses( wpautop( $horizon_description ), 'horizon_kses_content' );
						?>
						</div>
						<?php
					}
				}

				// Content (widgets)
				?>
				<div class="front_page_section_output front_page_section_woocommerce_output list_products shop_mode_thumbs">
					<?php
					if ( 'products' == $horizon_woocommerce_sc ) {
						$horizon_woocommerce_sc_ids      = horizon_get_theme_option( 'front_page_woocommerce_products_per_page' );
						$horizon_woocommerce_sc_per_page = count( explode( ',', $horizon_woocommerce_sc_ids ) );
					} else {
						$horizon_woocommerce_sc_per_page = max( 1, (int) horizon_get_theme_option( 'front_page_woocommerce_products_per_page' ) );
					}
					$horizon_woocommerce_sc_columns = max( 1, min( $horizon_woocommerce_sc_per_page, (int) horizon_get_theme_option( 'front_page_woocommerce_products_columns' ) ) );
					echo do_shortcode(
						"[{$horizon_woocommerce_sc}"
										. ( 'products' == $horizon_woocommerce_sc
												? ' ids="' . esc_attr( $horizon_woocommerce_sc_ids ) . '"'
												: '' )
										. ( 'product_category' == $horizon_woocommerce_sc
												? ' category="' . esc_attr( horizon_get_theme_option( 'front_page_woocommerce_products_categories' ) ) . '"'
												: '' )
										. ( 'best_selling_products' != $horizon_woocommerce_sc
												? ' orderby="' . esc_attr( horizon_get_theme_option( 'front_page_woocommerce_products_orderby' ) ) . '"'
													. ' order="' . esc_attr( horizon_get_theme_option( 'front_page_woocommerce_products_order' ) ) . '"'
												: '' )
										. ' per_page="' . esc_attr( $horizon_woocommerce_sc_per_page ) . '"'
										. ' columns="' . esc_attr( $horizon_woocommerce_sc_columns ) . '"'
						. ']'
					);
					?>
				</div>
			</div>
		</div>
	</div>
	<?php
}
