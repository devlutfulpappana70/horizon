<?php
/**
 * The Portfolio template to display the content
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

$horizon_post_format = get_post_format();
$horizon_post_format = empty( $horizon_post_format ) ? 'standard' : str_replace( 'post-format-', '', $horizon_post_format );

?><div class="
<?php
if ( ! empty( $horizon_template_args['slider'] ) ) {
	echo ' slider-slide swiper-slide';
} else {
	echo ( horizon_is_blog_style_use_masonry( $horizon_blog_style[0] ) ? 'masonry_item masonry_item-1_' . esc_attr( $horizon_columns ) : esc_attr( $horizon_columns_class ));
}
?>
"><article id="post-<?php the_ID(); ?>" 
	<?php
	post_class(
		'post_item post_item_container post_format_' . esc_attr( $horizon_post_format )
		. ' post_layout_portfolio'
		. ' post_layout_portfolio_' . esc_attr( $horizon_columns )
		. ( 'portfolio' != $horizon_blog_style[0] ? ' ' . esc_attr( $horizon_blog_style[0] )  . '_' . esc_attr( $horizon_columns ) : '' )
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

	$horizon_hover   = ! empty( $horizon_template_args['hover'] ) && ! horizon_is_inherit( $horizon_template_args['hover'] )
								? $horizon_template_args['hover']
								: horizon_get_theme_option( 'image_hover' );

	if ( 'dots' == $horizon_hover ) {
		$horizon_post_link = empty( $horizon_template_args['no_links'] )
								? ( ! empty( $horizon_template_args['link'] )
									? $horizon_template_args['link']
									: get_permalink()
									)
								: '';
		$horizon_target    = ! empty( $horizon_post_link ) && horizon_is_external_url( $horizon_post_link )
								? ' target="_blank" rel="nofollow"'
								: '';
	}
	
	// Meta parts
	$horizon_components = ! empty( $horizon_template_args['meta_parts'] )
							? ( is_array( $horizon_template_args['meta_parts'] )
								? $horizon_template_args['meta_parts']
								: explode( ',', $horizon_template_args['meta_parts'] )
								)
							: horizon_array_get_keys_by_value( horizon_get_theme_option( 'meta_parts' ) );

	// Featured image
	horizon_show_post_featured( apply_filters( 'horizon_filter_args_featured',
        array(
			'hover'         => $horizon_hover,
			'no_links'      => ! empty( $horizon_template_args['no_links'] ),
			'thumb_size'    => ! empty( $horizon_template_args['thumb_size'] )
								? $horizon_template_args['thumb_size']
								: horizon_get_thumb_size(
									horizon_is_blog_style_use_masonry( $horizon_blog_style[0] )
										? (	strpos( horizon_get_theme_option( 'body_style' ), 'full' ) !== false || $horizon_columns < 3
											? 'masonry-big'
											: 'masonry'
											)
										: (	strpos( horizon_get_theme_option( 'body_style' ), 'full' ) !== false || $horizon_columns < 3
											? 'square'
											: 'square'
											)
								),
			'thumb_bg' => horizon_is_blog_style_use_masonry( $horizon_blog_style[0] ) ? false : true,
			'show_no_image' => true,
			'meta_parts'    => $horizon_components,
			'class'         => 'dots' == $horizon_hover ? 'hover_with_info' : '',
			'post_info'     => 'dots' == $horizon_hover
										? '<div class="post_info"><h5 class="post_title">'
											. ( ! empty( $horizon_post_link )
												? '<a href="' . esc_url( $horizon_post_link ) . '"' . ( ! empty( $target ) ? $target : '' ) . '>'
												: ''
												)
												. esc_html( get_the_title() ) 
											. ( ! empty( $horizon_post_link )
												? '</a>'
												: ''
												)
											. '</h5></div>'
										: '',
            'thumb_ratio'   => 'info' == $horizon_hover ?  '100:102' : '',
        ),
        'content-portfolio',
        $horizon_template_args
    ) );
	?>
</article></div><?php
// Need opening PHP-tag above, because <article> is a inline-block element (used as column)!