<?php
/**
 * 'Band' template to display the content
 *
 * Used for index/archive/search.
 *
 * @package HORIZON
 * @since HORIZON 1.71.0
 */

$horizon_template_args = get_query_var( 'horizon_template_args' );
if ( ! is_array( $horizon_template_args ) ) {
	$horizon_template_args = array(
								'type'    => 'band',
								'columns' => 1
								);
}

$horizon_columns       = 1;

$horizon_expanded      = ! horizon_sidebar_present() && horizon_get_theme_option( 'expand_content' ) == 'expand';

$horizon_post_format   = get_post_format();
$horizon_post_format   = empty( $horizon_post_format ) ? 'standard' : str_replace( 'post-format-', '', $horizon_post_format );

if ( is_array( $horizon_template_args ) ) {
	$horizon_columns    = empty( $horizon_template_args['columns'] ) ? 1 : max( 1, $horizon_template_args['columns'] );
	$horizon_blog_style = array( $horizon_template_args['type'], $horizon_columns );
	if ( ! empty( $horizon_template_args['slider'] ) ) {
		?><div class="slider-slide swiper-slide">
		<?php
	} elseif ( $horizon_columns > 1 ) {
	    $horizon_columns_class = horizon_get_column_class( 1, $horizon_columns, ! empty( $horizon_template_args['columns_tablet']) ? $horizon_template_args['columns_tablet'] : '', ! empty($horizon_template_args['columns_mobile']) ? $horizon_template_args['columns_mobile'] : '' );
				?><div class="<?php echo esc_attr( $horizon_columns_class ); ?>"><?php
	}
}
?>
<article id="post-<?php the_ID(); ?>" data-post-id="<?php the_ID(); ?>"
	<?php
	post_class( 'post_item post_item_container post_layout_band post_format_' . esc_attr( $horizon_post_format ) );
	horizon_add_blog_animation( $horizon_template_args );
	?>
>
	<?php

	// Sticky label
	if ( is_sticky() && ! is_paged() ) {
		?>
		<span class="post_label label_sticky"></span>
		<?php
	}

	// Featured image
	$horizon_hover      = ! empty( $horizon_template_args['hover'] ) && ! horizon_is_inherit( $horizon_template_args['hover'] )
							? $horizon_template_args['hover']
							: horizon_get_theme_option( 'image_hover' );
	$horizon_components = ! empty( $horizon_template_args['meta_parts'] )
							? ( is_array( $horizon_template_args['meta_parts'] )
								? $horizon_template_args['meta_parts']
								: array_map( 'trim', explode( ',', $horizon_template_args['meta_parts'] ) )
								)
							: horizon_array_get_keys_by_value( horizon_get_theme_option( 'meta_parts' ) );
	horizon_show_post_featured( apply_filters( 'horizon_filter_args_featured',
		array(
			'no_links'   => ! empty( $horizon_template_args['no_links'] ),
			'hover'      => $horizon_hover,
			'meta_parts' => $horizon_components,
			'thumb_bg'   => true,
			'thumb_ratio'   => '1:1',
			'thumb_size' => ! empty( $horizon_template_args['thumb_size'] )
								? $horizon_template_args['thumb_size']
								: horizon_get_thumb_size( 
								in_array( $horizon_post_format, array( 'gallery', 'audio', 'video' ) )
									? ( strpos( horizon_get_theme_option( 'body_style' ), 'full' ) !== false
										? 'full'
										: ( $horizon_expanded 
											? 'big' 
											: 'medium-square'
											)
										)
									: 'masonry-big'
								)
		),
		'content-band',
		$horizon_template_args
	) );

	?><div class="post_content_wrap"><?php

		// Title and post meta
		$horizon_show_title = get_the_title() != '';
		$horizon_show_meta  = count( $horizon_components ) > 0 && ! in_array( $horizon_hover, array( 'border', 'pull', 'slide', 'fade', 'info' ) );
		if ( $horizon_show_title ) {
			?>
			<div class="post_header entry-header">
				<?php
				// Categories
				if ( apply_filters( 'horizon_filter_show_blog_categories', $horizon_show_meta && in_array( 'categories', $horizon_components ), array( 'categories' ), 'band' ) ) {
					do_action( 'horizon_action_before_post_category' );
					?>
					<div class="post_category">
						<?php
						horizon_show_post_meta( apply_filters(
															'horizon_filter_post_meta_args',
															array(
																'components' => 'categories',
																'seo'        => false,
																'echo'       => true,
																'cat_sep'    => false,
																),
															'hover_' . $horizon_hover, 1
															)
											);
						?>
					</div>
					<?php
					$horizon_components = horizon_array_delete_by_value( $horizon_components, 'categories' );
					do_action( 'horizon_action_after_post_category' );
				}
				// Post title
				if ( apply_filters( 'horizon_filter_show_blog_title', true, 'band' ) ) {
					do_action( 'horizon_action_before_post_title' );
					if ( empty( $horizon_template_args['no_links'] ) ) {
						the_title( sprintf( '<h4 class="post_title entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h4>' );
					} else {
						the_title( '<h4 class="post_title entry-title">', '</h4>' );
					}
					do_action( 'horizon_action_after_post_title' );
				}
				?>
			</div><!-- .post_header -->
			<?php
		}

		// Post content
		if ( ! isset( $horizon_template_args['excerpt_length'] ) && ! in_array( $horizon_post_format, array( 'gallery', 'audio', 'video' ) ) ) {
			$horizon_template_args['excerpt_length'] = 13;
		}
		if ( apply_filters( 'horizon_filter_show_blog_excerpt', empty( $horizon_template_args['hide_excerpt'] ) && horizon_get_theme_option( 'excerpt_length' ) > 0, 'band' ) ) {
			?>
			<div class="post_content entry-content">
				<?php
				// Post content area
				horizon_show_post_content( $horizon_template_args, '<div class="post_content_inner">', '</div>' );
				?>
			</div><!-- .entry-content -->
			<?php
		}
		// Post meta
		if ( apply_filters( 'horizon_filter_show_blog_meta', $horizon_show_meta, $horizon_components, 'band' ) ) {
			if ( count( $horizon_components ) > 0 ) {
				do_action( 'horizon_action_before_post_meta' );
				horizon_show_post_meta(
					apply_filters(
						'horizon_filter_post_meta_args', array(
							'components' => join( ',', $horizon_components ),
							'seo'        => false,
							'echo'       => true,
						), 'band', 1
					)
				);
				do_action( 'horizon_action_after_post_meta' );
			}
		}
		// More button
		if ( apply_filters( 'horizon_filter_show_blog_readmore', ! $horizon_show_title || ! empty( $horizon_template_args['more_button'] ), 'band' ) ) {
			if ( empty( $horizon_template_args['no_links'] ) ) {
				do_action( 'horizon_action_before_post_readmore' );
				horizon_show_post_more_link( $horizon_template_args, '<div class="more-wrap">', '</div>' );
				do_action( 'horizon_action_after_post_readmore' );
			}
		}
		?>
	</div>
</article>
<?php

if ( is_array( $horizon_template_args ) ) {
	if ( ! empty( $horizon_template_args['slider'] ) || $horizon_columns > 1 ) {
		?>
		</div>
		<?php
	}
}
