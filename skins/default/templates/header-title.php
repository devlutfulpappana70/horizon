<?php
/**
 * The template to display the page title and breadcrumbs
 *
 * @package HORIZON
 * @since HORIZON 1.0
 */

// Page (category, tag, archive, author) title

if ( horizon_need_page_title() ) {
	horizon_sc_layouts_showed( 'title', true );
	horizon_sc_layouts_showed( 'postmeta', true );
	?>
	<div class="top_panel_title sc_layouts_row sc_layouts_row_type_normal">
		<div class="content_wrap">
			<div class="sc_layouts_column sc_layouts_column_align_center">
				<div class="sc_layouts_item">
					<div class="sc_layouts_title sc_align_center">
						<?php
						// Post meta on the single post
						if ( is_single() ) {
							?>
							<div class="sc_layouts_title_meta">
							<?php
								horizon_show_post_meta(
									apply_filters(
										'horizon_filter_post_meta_args', array(
											'components' => join( ',', horizon_array_get_keys_by_value( horizon_get_theme_option( 'meta_parts' ) ) ),
											'counters'   => join( ',', horizon_array_get_keys_by_value( horizon_get_theme_option( 'counters' ) ) ),
											'seo'        => horizon_is_on( horizon_get_theme_option( 'seo_snippets' ) ),
										), 'header', 1
									)
								);
							?>
							</div>
							<?php
						}

						// Blog/Post title
						?>
						<div class="sc_layouts_title_title">
							<?php
							$horizon_blog_title           = horizon_get_blog_title();
							$horizon_blog_title_text      = '';
							$horizon_blog_title_class     = '';
							$horizon_blog_title_link      = '';
							$horizon_blog_title_link_text = '';
							if ( is_array( $horizon_blog_title ) ) {
								$horizon_blog_title_text      = $horizon_blog_title['text'];
								$horizon_blog_title_class     = ! empty( $horizon_blog_title['class'] ) ? ' ' . $horizon_blog_title['class'] : '';
								$horizon_blog_title_link      = ! empty( $horizon_blog_title['link'] ) ? $horizon_blog_title['link'] : '';
								$horizon_blog_title_link_text = ! empty( $horizon_blog_title['link_text'] ) ? $horizon_blog_title['link_text'] : '';
							} else {
								$horizon_blog_title_text = $horizon_blog_title;
							}
							?>
							<h1 itemprop="headline" class="sc_layouts_title_caption<?php echo esc_attr( $horizon_blog_title_class ); ?>">
								<?php
								$horizon_top_icon = horizon_get_term_image_small();
								if ( ! empty( $horizon_top_icon ) ) {
									$horizon_attr = horizon_getimagesize( $horizon_top_icon );
									?>
									<img src="<?php echo esc_url( $horizon_top_icon ); ?>" alt="<?php esc_attr_e( 'Site icon', 'horizon' ); ?>"
										<?php
										if ( ! empty( $horizon_attr[3] ) ) {
											horizon_show_layout( $horizon_attr[3] );
										}
										?>
									>
									<?php
								}
								echo wp_kses_data( $horizon_blog_title_text );
								?>
							</h1>
							<?php
							if ( ! empty( $horizon_blog_title_link ) && ! empty( $horizon_blog_title_link_text ) ) {
								?>
								<a href="<?php echo esc_url( $horizon_blog_title_link ); ?>" class="theme_button theme_button_small sc_layouts_title_link"><?php echo esc_html( $horizon_blog_title_link_text ); ?></a>
								<?php
							}

							// Category/Tag description
							if ( ! is_paged() && ( is_category() || is_tag() || is_tax() ) ) {
								the_archive_description( '<div class="sc_layouts_title_description">', '</div>' );
							}

							?>
						</div>
						<?php

						// Breadcrumbs
						ob_start();
						do_action( 'horizon_action_breadcrumbs' );
						$horizon_breadcrumbs = ob_get_contents();
						ob_end_clean();
						horizon_show_layout( $horizon_breadcrumbs, '<div class="sc_layouts_title_breadcrumbs">', '</div>' );
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
}
