<?php
/**
 * The custom template to display the content
 *
 * Used for index/archive/search.
 *
 * @package HORIZON
 * @since HORIZON 1.0.50
 */

$horizon_template_args = get_query_var( 'horizon_template_args' );
if ( is_array( $horizon_template_args ) ) {
	$horizon_columns    = empty( $horizon_template_args['columns'] ) ? 2 : max( 1, $horizon_template_args['columns'] );
	$horizon_blog_style = array( $horizon_template_args['type'], $horizon_columns );
} else {
	$horizon_template_args = array();
	$horizon_blog_style = explode( '_', horizon_get_theme_option( 'blog_style' ) );
	$horizon_columns    = empty( $horizon_blog_style[1] ) ? 2 : max( 1, $horizon_blog_style[1] );
}
$horizon_blog_id       = horizon_get_custom_blog_id( join( '_', $horizon_blog_style ) );
$horizon_blog_style[0] = str_replace( 'blog-custom-', '', $horizon_blog_style[0] );
$horizon_expanded      = ! horizon_sidebar_present() && horizon_get_theme_option( 'expand_content' ) == 'expand';
$horizon_components    = ! empty( $horizon_template_args['meta_parts'] )
							? ( is_array( $horizon_template_args['meta_parts'] )
								? join( ',', $horizon_template_args['meta_parts'] )
								: $horizon_template_args['meta_parts']
								)
							: horizon_array_get_keys_by_value( horizon_get_theme_option( 'meta_parts' ) );
$horizon_post_format   = get_post_format();
$horizon_post_format   = empty( $horizon_post_format ) ? 'standard' : str_replace( 'post-format-', '', $horizon_post_format );

$horizon_blog_meta     = horizon_get_custom_layout_meta( $horizon_blog_id );
$horizon_custom_style  = ! empty( $horizon_blog_meta['scripts_required'] ) ? $horizon_blog_meta['scripts_required'] : 'none';

if ( ! empty( $horizon_template_args['slider'] ) || $horizon_columns > 1 || ! horizon_is_off( $horizon_custom_style ) ) {
	?><div class="
		<?php
		if ( ! empty( $horizon_template_args['slider'] ) ) {
			echo 'slider-slide swiper-slide';
		} else {
			echo esc_attr( ( horizon_is_off( $horizon_custom_style ) ? 'column' : sprintf( '%1$s_item %1$s_item', $horizon_custom_style ) ) . "-1_{$horizon_columns}" );
		}
		?>
	">
	<?php
}
?>
<article id="post-<?php the_ID(); ?>" data-post-id="<?php the_ID(); ?>"
	<?php
	post_class(
			'post_item post_item_container post_format_' . esc_attr( $horizon_post_format )
					. ' post_layout_custom post_layout_custom_' . esc_attr( $horizon_columns )
					. ' post_layout_' . esc_attr( $horizon_blog_style[0] )
					. ' post_layout_' . esc_attr( $horizon_blog_style[0] ) . '_' . esc_attr( $horizon_columns )
					. ( ! horizon_is_off( $horizon_custom_style )
						? ' post_layout_' . esc_attr( $horizon_custom_style )
							. ' post_layout_' . esc_attr( $horizon_custom_style ) . '_' . esc_attr( $horizon_columns )
						: ''
						)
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
	// Custom layout
	do_action( 'horizon_action_show_layout', $horizon_blog_id, get_the_ID() );
	?>
</article><?php
if ( ! empty( $horizon_template_args['slider'] ) || $horizon_columns > 1 || ! horizon_is_off( $horizon_custom_style ) ) {
	?></div><?php
	// Need opening PHP-tag above just after </div>, because <div> is a inline-block element (used as column)!
}
