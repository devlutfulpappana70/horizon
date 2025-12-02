<?php
/**
 * The default template to display the content
 *
 * Used for index/archive/search.
 *
 * @package HORIZON
 * @since HORIZON 1.0
 */

$horizon_template_args = get_query_var( 'horizon_template_args' );
$horizon_columns = 1;
if ( is_array( $horizon_template_args ) ) {
	$horizon_columns    = empty( $horizon_template_args['columns'] ) ? 1 : max( 1, $horizon_template_args['columns'] );
	$horizon_blog_style = array( $horizon_template_args['type'], $horizon_columns );
	if ( ! empty( $horizon_template_args['slider'] ) ) {
		?><div class="slider-slide swiper-slide">
		<?php
	} elseif ( $horizon_columns > 1 ) {
	    $horizon_columns_class = horizon_get_column_class( 1, $horizon_columns, ! empty( $horizon_template_args['columns_tablet']) ? $horizon_template_args['columns_tablet'] : '', ! empty($horizon_template_args['columns_mobile']) ? $horizon_template_args['columns_mobile'] : '' );
		?>
		<div class="<?php echo esc_attr( $horizon_columns_class ); ?>">
		<?php
	}
} else {
	$horizon_template_args = array();
}
$horizon_expanded    = ! horizon_sidebar_present() && horizon_get_theme_option( 'expand_content' ) == 'expand';
$horizon_post_format = get_post_format();
$horizon_post_format = empty( $horizon_post_format ) ? 'standard' : str_replace( 'post-format-', '', $horizon_post_format );
?>
<article id="post-<?php the_ID(); ?>" data-post-id="<?php the_ID(); ?>"
	<?php
	post_class( 'post_item post_item_container post_layout_excerpt post_format_' . esc_attr( $horizon_post_format ) );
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
			'thumb_size' => ! empty( $horizon_template_args['thumb_size'] )
							? $horizon_template_args['thumb_size']
							: horizon_get_thumb_size( strpos( horizon_get_theme_option( 'body_style' ), 'full' ) !== false
								? 'full'
								: ( $horizon_expanded 
									? 'huge' 
									: 'big' 
									)
								),
		),
		'content-excerpt',
		$horizon_template_args
	) );

	// Title and post meta
	$horizon_show_title = get_the_title() != '';
	$horizon_show_meta  = count( $horizon_components ) > 0 && ! in_array( $horizon_hover, array( 'border', 'pull', 'slide', 'fade', 'info' ) );

	if ( $horizon_show_title ) {
		?>
		<div class="post_header entry-header">
			<?php
			// Post title
			if ( apply_filters( 'horizon_filter_show_blog_title', true, 'excerpt' ) ) {
				do_action( 'horizon_action_before_post_title' );
				if ( empty( $horizon_template_args['no_links'] ) ) {
					the_title( sprintf( '<h3 class="post_title entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h3>' );
				} else {
					the_title( '<h3 class="post_title entry-title">', '</h3>' );
				}
				do_action( 'horizon_action_after_post_title' );
			}
			?>
		</div><!-- .post_header -->
		<?php
	}

	// Post content
	if ( apply_filters( 'horizon_filter_show_blog_excerpt', empty( $horizon_template_args['hide_excerpt'] ) && horizon_get_theme_option( 'excerpt_length' ) > 0, 'excerpt' ) ) {
		?>
		<div class="post_content entry-content">
			<?php

			// Post meta
			if ( apply_filters( 'horizon_filter_show_blog_meta', $horizon_show_meta, $horizon_components, 'excerpt' ) ) {
				if ( count( $horizon_components ) > 0 ) {
					do_action( 'horizon_action_before_post_meta' );
					horizon_show_post_meta(
						apply_filters(
							'horizon_filter_post_meta_args', array(
								'components' => join( ',', $horizon_components ),
								'seo'        => false,
								'echo'       => true,
							), 'excerpt', 1
						)
					);
					do_action( 'horizon_action_after_post_meta' );
				}
			}

			if ( horizon_get_theme_option( 'blog_content' ) == 'fullpost' ) {
				// Post content area
				?>
				<div class="post_content_inner">
					<?php
					do_action( 'horizon_action_before_full_post_content' );
					the_content( '' );
					do_action( 'horizon_action_after_full_post_content' );
					?>
				</div>
				<?php
				// Inner pages
				wp_link_pages(
					array(
						'before'      => '<div class="page_links"><span class="page_links_title">' . esc_html__( 'Pages:', 'horizon' ) . '</span>',
						'after'       => '</div>',
						'link_before' => '<span>',
						'link_after'  => '</span>',
						'pagelink'    => '<span class="screen-reader-text">' . esc_html__( 'Page', 'horizon' ) . ' </span>%',
						'separator'   => '<span class="screen-reader-text">, </span>',
					)
				);
			} else {
				// Post content area
				horizon_show_post_content( $horizon_template_args, '<div class="post_content_inner">', '</div>' );
			}

			// More button
			if ( apply_filters( 'horizon_filter_show_blog_readmore',  ! isset( $horizon_template_args['more_button'] ) || ! empty( $horizon_template_args['more_button'] ), 'excerpt' ) ) {
				if ( empty( $horizon_template_args['no_links'] ) ) {
					do_action( 'horizon_action_before_post_readmore' );
					if ( horizon_get_theme_option( 'blog_content' ) != 'fullpost' ) {
						horizon_show_post_more_link( $horizon_template_args, '<p>', '</p>' );
					} else {
						horizon_show_post_comments_link( $horizon_template_args, '<p>', '</p>' );
					}
					do_action( 'horizon_action_after_post_readmore' );
				}
			}

			?>
		</div><!-- .entry-content -->
		<?php
	}
	?>
</article>
<?php

if ( is_array( $horizon_template_args ) ) {
	if ( ! empty( $horizon_template_args['slider'] ) || $horizon_columns > 1 ) {
		?>
		</div>
		<?php
	}
}
