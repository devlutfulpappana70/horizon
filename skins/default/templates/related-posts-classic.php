<?php
/**
 * The template 'Style 2' to displaying related posts
 *
 * @package HORIZON
 * @since HORIZON 1.0
 */

$horizon_link        = get_permalink();
$horizon_post_format = get_post_format();
$horizon_post_format = empty( $horizon_post_format ) ? 'standard' : str_replace( 'post-format-', '', $horizon_post_format );
?><div id="post-<?php the_ID(); ?>" <?php post_class( 'related_item post_format_' . esc_attr( $horizon_post_format ) ); ?> data-post-id="<?php the_ID(); ?>">
	<?php
	horizon_show_post_featured(
		array(
			'thumb_ratio'   => '300:223',
			'thumb_size'    => apply_filters( 'horizon_filter_related_thumb_size', horizon_get_thumb_size( (int) horizon_get_theme_option( 'related_posts' ) == 1 ? 'huge' : 'square' ) ),
		)
	);
	?>
	<div class="post_header entry-header">
		<?php
		if ( in_array( get_post_type(), array( 'post', 'attachment' ) ) ) {

			horizon_show_post_meta(
				array(
					'components' => 'categories',
					'class'      => 'post_meta_categories',
				)
			);

		}
		?>
		<h6 class="post_title entry-title"><a href="<?php echo esc_url( $horizon_link ); ?>"><?php
			if ( '' == get_the_title() ) {
				esc_html_e( '- No title -', 'horizon' );
			} else {
				the_title();
			}
		?></a></h6>
	</div>
</div>
