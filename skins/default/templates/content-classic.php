<?php
/**
 * The Classic template to display the content
 *
 * Used for index/archive/search.
 *
 * @package HORIZON
 * @since HORIZON 1.0
 */

$horizon_template_args = get_query_var( 'horizon_template_args' );

if ( is_array( $horizon_template_args ) ) {
	$horizon_columns    = empty( $horizon_template_args['columns'] ) ? 2 : max( 1, $horizon_template_args['columns'] );
	$horizon_blog_style = array( $horizon_template_args['type'], $horizon_columns );
    $horizon_columns_class = horizon_get_column_class( 1, $horizon_columns, ! empty( $horizon_template_args['columns_tablet']) ? $horizon_template_args['columns_tablet'] : '', ! empty($horizon_template_args['columns_mobile']) ? $horizon_template_args['columns_mobile'] : '' );
} else {
	$horizon_template_args = array();
	$horizon_blog_style = explode( '_', horizon_get_theme_option( 'blog_style' ) );
	$horizon_columns    = empty( $horizon_blog_style[1] ) ? 2 : max( 1, $horizon_blog_style[1] );
    $horizon_columns_class = horizon_get_column_class( 1, $horizon_columns );
}
$horizon_expanded   = ! horizon_sidebar_present() && horizon_get_theme_option( 'expand_content' ) == 'expand';

$horizon_post_format = get_post_format();
$horizon_post_format = empty( $horizon_post_format ) ? 'standard' : str_replace( 'post-format-', '', $horizon_post_format );

?><div class="<?php
	if ( ! empty( $horizon_template_args['slider'] ) ) {
		echo ' slider-slide swiper-slide';
	} else {
		echo ( horizon_is_blog_style_use_masonry( $horizon_blog_style[0] ) ? 'masonry_item masonry_item-1_' . esc_attr( $horizon_columns ) : esc_attr( $horizon_columns_class ) );
	}
?>"><article id="post-<?php the_ID(); ?>" data-post-id="<?php the_ID(); ?>"
	<?php
	post_class(
		'post_item post_item_container post_format_' . esc_attr( $horizon_post_format )
				. ' post_layout_classic post_layout_classic_' . esc_attr( $horizon_columns )
				. ' post_layout_' . esc_attr( $horizon_blog_style[0] )
				. ' post_layout_' . esc_attr( $horizon_blog_style[0] ) . '_' . esc_attr( $horizon_columns )
	);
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
								: explode( ',', $horizon_template_args['meta_parts'] )
								)
							: horizon_array_get_keys_by_value( horizon_get_theme_option( 'meta_parts' ) );

	horizon_show_post_featured( apply_filters( 'horizon_filter_args_featured',
		array(
			'thumb_size' => ! empty( $horizon_template_args['thumb_size'] )
				? $horizon_template_args['thumb_size']
				: horizon_get_thumb_size(
					'classic' == $horizon_blog_style[0]
						? ( strpos( horizon_get_theme_option( 'body_style' ), 'full' ) !== false
								? ( $horizon_columns > 2 ? 'big' : 'huge' )
								: ( $horizon_columns > 2
									? ( $horizon_expanded ? 'square' : 'square' )
									: ($horizon_columns > 1 ? 'square' : ( $horizon_expanded ? 'huge' : 'big' ))
									)
							)
						: ( strpos( horizon_get_theme_option( 'body_style' ), 'full' ) !== false
								? ( $horizon_columns > 2 ? 'masonry-big' : 'full' )
								: ($horizon_columns === 1 ? ( $horizon_expanded ? 'huge' : 'big' ) : ( $horizon_columns <= 2 && $horizon_expanded ? 'masonry-big' : 'masonry' ))
							)
			),
			'hover'      => $horizon_hover,
			'meta_parts' => $horizon_components,
			'no_links'   => ! empty( $horizon_template_args['no_links'] ),
        ),
        'content-classic',
        $horizon_template_args
    ) );

	// Title and post meta
	$horizon_show_title = get_the_title() != '';
	$horizon_show_meta  = count( $horizon_components ) > 0 && ! in_array( $horizon_hover, array( 'border', 'pull', 'slide', 'fade', 'info' ) );

	if ( $horizon_show_title ) {
		?>
		<div class="post_header entry-header">
			<?php

			// Post meta
			if ( apply_filters( 'horizon_filter_show_blog_meta', $horizon_show_meta, $horizon_components, 'classic' ) ) {
				if ( count( $horizon_components ) > 0 ) {
					do_action( 'horizon_action_before_post_meta' );
					horizon_show_post_meta(
						apply_filters(
							'horizon_filter_post_meta_args', array(
							'components' => join( ',', $horizon_components ),
							'seo'        => false,
							'echo'       => true,
						), $horizon_blog_style[0], $horizon_columns
						)
					);
					do_action( 'horizon_action_after_post_meta' );
				}
			}

			// Post title
			if ( apply_filters( 'horizon_filter_show_blog_title', true, 'classic' ) ) {
				do_action( 'horizon_action_before_post_title' );
				if ( empty( $horizon_template_args['no_links'] ) ) {
					the_title( sprintf( '<h4 class="post_title entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h4>' );
				} else {
					the_title( '<h4 class="post_title entry-title">', '</h4>' );
				}
				do_action( 'horizon_action_after_post_title' );
			}

			if( !in_array( $horizon_post_format, array( 'quote', 'aside', 'link', 'status' ) ) ) {
				// More button
				if ( apply_filters( 'horizon_filter_show_blog_readmore', ! $horizon_show_title || ! empty( $horizon_template_args['more_button'] ), 'classic' ) ) {
					if ( empty( $horizon_template_args['no_links'] ) ) {
						do_action( 'horizon_action_before_post_readmore' );
						horizon_show_post_more_link( $horizon_template_args, '<div class="more-wrap">', '</div>' );
						do_action( 'horizon_action_after_post_readmore' );
					}
				}
			}
			?>
		</div><!-- .entry-header -->
		<?php
	}

	// Post content
	if( in_array( $horizon_post_format, array( 'quote', 'aside', 'link', 'status' ) ) ) {
		ob_start();
		if (apply_filters('horizon_filter_show_blog_excerpt', empty($horizon_template_args['hide_excerpt']) && horizon_get_theme_option('excerpt_length') > 0, 'classic')) {
			horizon_show_post_content($horizon_template_args, '<div class="post_content_inner">', '</div>');
		}
		// More button
		if(! empty( $horizon_template_args['more_button'] )) {
			if ( empty( $horizon_template_args['no_links'] ) ) {
				do_action( 'horizon_action_before_post_readmore' );
				horizon_show_post_more_link( $horizon_template_args, '<div class="more-wrap">', '</div>' );
				do_action( 'horizon_action_after_post_readmore' );
			}
		}
		$horizon_content = ob_get_contents();
		ob_end_clean();
		horizon_show_layout($horizon_content, '<div class="post_content entry-content">', '</div><!-- .entry-content -->');
	}
	?>

</article></div><?php
// Need opening PHP-tag above, because <div> is a inline-block element (used as column)!
