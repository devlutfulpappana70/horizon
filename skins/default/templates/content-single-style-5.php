<?php
/**
 * The "Style 5" template to display the content of the single post or attachment:
 * featured image placed to the post header and title placed inside content
 *
 * @package HORIZON
 * @since HORIZON 1.75.0
 */
?>
<article id="post-<?php the_ID(); ?>"
	<?php
	post_class( 'post_item_single'
		. ' post_type_' . esc_attr( get_post_type() ) 
		. ' post_format_' . esc_attr( str_replace( 'post-format-', '', get_post_format() ) )
	);
	horizon_add_seo_itemprops();
	?>
>
<?php

	do_action( 'horizon_action_before_post_data' );

	horizon_add_seo_snippets();

	// Single post thumbnail and title
	if ( apply_filters( 'horizon_filter_single_post_header', is_singular( 'post' ) || is_singular( 'attachment' ) ) ) {
        $horizon_post_format = str_replace( 'post-format-', '', get_post_format() );
        $post_meta = in_array( $horizon_post_format, array( 'video' ) ) ? get_post_meta( get_the_ID(), 'trx_addons_options', true ) : false;
        $video_autoplay = ! empty( $post_meta['video_autoplay'] )
            && ! empty( $post_meta['video_list'] )
            && is_array( $post_meta['video_list'] )
            && count( $post_meta['video_list'] ) == 1
            && ( ! empty( $post_meta['video_list'][0]['video_url'] ) || ! empty( $post_meta['video_list'][0]['video_embed'] ) );

        // Featured image
		ob_start();
		horizon_show_post_featured_image( array(
			'thumb_bg' => false,
			'class'    => 'alignwide',
            'popup'    => false,
            'class_avg' => $video_autoplay
                ? 'with_video with_video_autoplay'   // 'with_thumb' is removed
                : '',
            'autoplay'  => $video_autoplay,
            'post_meta' => $post_meta
		) );
		$horizon_post_header = ob_get_contents();
		ob_end_clean();
		$horizon_with_featured_image = horizon_is_with_featured_image( $horizon_post_header );
		if ( strpos( $horizon_post_header, 'post_featured' ) !== false
			|| strpos( $horizon_post_header, 'post_meta' ) !== false
		) {
			?>
			<div class="post_header_wrap post_header_wrap_in_content post_header_wrap_style_<?php
				echo esc_attr( horizon_get_theme_option( 'single_style' ) );
				if ( $horizon_with_featured_image ) {
					echo ' with_featured_image';
				}
			?>">
				<?php
				horizon_show_layout( $horizon_post_header );
				?>
			</div>
			<?php
		}
	}

	do_action( 'horizon_action_before_post_content' );

	// Post content
	$horizon_share_position = horizon_array_get_keys_by_value( horizon_get_theme_option( 'share_position' ) );
	?>
	<div class="post_content post_content_single entry-content<?php
		if ( in_array( 'left', $horizon_share_position ) ) {
			echo ' post_info_vertical_present' . ( in_array( 'top', $horizon_share_position ) ? ' post_info_vertical_hide_on_mobile' : '' );
		}
	?>" itemprop="mainEntityOfPage">
		<?php
		if ( in_array( 'left', $horizon_share_position ) ) {
			?><div class="post_info_vertical<?php
				if ( horizon_get_theme_option( 'share_fixed' ) > 0 ) {
					echo ' post_info_vertical_fixed';
				}
			?>"><?php
				horizon_show_post_meta(
					apply_filters(
						'horizon_filter_post_meta_args',
						array(
							'components'      => 'share',
							'class'           => 'post_share_vertical',
							'share_type'      => 'block',
							'share_direction' => 'vertical',
						),
						'single',
						1
					)
				);
			?></div><?php
		}
		the_content();
		?>
	</div><!-- .entry-content -->
	<?php
	do_action( 'horizon_action_after_post_content' );
	
	// Post footer: Tags, likes, share, author, prev/next links and comments
	do_action( 'horizon_action_before_post_footer' );
	?>
	<div class="post_footer post_footer_single entry-footer">
		<?php
		horizon_show_post_pagination();
		if ( is_single() && ! is_attachment() ) {
			horizon_show_post_footer();
		}
		?>
	</div>
	<?php
	do_action( 'horizon_action_after_post_footer' );
	?>
</article>
