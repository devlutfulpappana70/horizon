<?php
/**
 * The Footer: widgets area, logo, footer menu and socials
 *
 * @package HORIZON
 * @since HORIZON 1.0
 */

							do_action( 'horizon_action_page_content_end_text' );
							
							// Widgets area below the content
							horizon_create_widgets_area( 'widgets_below_content' );
						
							do_action( 'horizon_action_page_content_end' );
							?>
						</div>
						<?php
						
						do_action( 'horizon_action_after_page_content' );

						// Show main sidebar
						get_sidebar();

						do_action( 'horizon_action_content_wrap_end' );
						?>
					</div>
					<?php

					do_action( 'horizon_action_after_content_wrap' );

					// Widgets area below the page and related posts below the page
					$horizon_body_style = horizon_get_theme_option( 'body_style' );
					$horizon_widgets_name = horizon_get_theme_option( 'widgets_below_page' );
					$horizon_show_widgets = ! horizon_is_off( $horizon_widgets_name ) && is_active_sidebar( $horizon_widgets_name );
					$horizon_show_related = horizon_is_single() && horizon_get_theme_option( 'related_position' ) == 'below_page';
					if ( $horizon_show_widgets || $horizon_show_related ) {
						if ( 'fullscreen' != $horizon_body_style ) {
							?>
							<div class="content_wrap">
							<?php
						}
						// Show related posts before footer
						if ( $horizon_show_related ) {
							do_action( 'horizon_action_related_posts' );
						}

						// Widgets area below page content
						if ( $horizon_show_widgets ) {
							horizon_create_widgets_area( 'widgets_below_page' );
						}
						if ( 'fullscreen' != $horizon_body_style ) {
							?>
							</div>
							<?php
						}
					}
					do_action( 'horizon_action_page_content_wrap_end' );
					?>
			</div>
			<?php
			do_action( 'horizon_action_after_page_content_wrap' );

			// Don't display the footer elements while actions 'full_post_loading' and 'prev_post_loading'
			if ( ( ! horizon_is_singular( 'post' ) && ! horizon_is_singular( 'attachment' ) ) || ! in_array ( horizon_get_value_gp( 'action' ), array( 'full_post_loading', 'prev_post_loading' ) ) ) {
				
				// Skip link anchor to fast access to the footer from keyboard
				?>
				<a id="footer_skip_link_anchor" class="horizon_skip_link_anchor" href="#"></a>
				<?php

				do_action( 'horizon_action_before_footer' );

				// Footer
				$horizon_footer_type = horizon_get_theme_option( 'footer_type' );
				if ( 'custom' == $horizon_footer_type && ! horizon_is_layouts_available() ) {
					$horizon_footer_type = 'default';
				}
				get_template_part( apply_filters( 'horizon_filter_get_template_part', "templates/footer-" . sanitize_file_name( $horizon_footer_type ) ) );

				do_action( 'horizon_action_after_footer' );

			}
			?>

			<?php do_action( 'horizon_action_page_wrap_end' ); ?>

		</div>

		<?php do_action( 'horizon_action_after_page_wrap' ); ?>

	</div>

	<?php do_action( 'horizon_action_after_body' ); ?>

	<?php wp_footer(); ?>

</body>
</html>