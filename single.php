<?php
/**
 * The template to display single post
 *
 * @package HORIZON
 * @since HORIZON 1.0
 */

// Full post loading
$full_post_loading          = horizon_get_value_gp( 'action' ) == 'full_post_loading';

// Prev post loading
$prev_post_loading          = horizon_get_value_gp( 'action' ) == 'prev_post_loading';
$prev_post_loading_type     = horizon_get_theme_option( 'posts_navigation_scroll_which_block' );

// Position of the related posts
$horizon_related_position   = horizon_get_theme_option( 'related_position' );

// Type of the prev/next post navigation
$horizon_posts_navigation   = horizon_get_theme_option( 'posts_navigation' );
$horizon_prev_post          = false;
$horizon_prev_post_same_cat = horizon_get_theme_option( 'posts_navigation_scroll_same_cat' );

// Rewrite style of the single post if current post loading via AJAX and featured image and title is not in the content
if ( ( $full_post_loading 
		|| 
		( $prev_post_loading && 'article' == $prev_post_loading_type )
	) 
	&& 
	! in_array( horizon_get_theme_option( 'single_style' ), array( 'style-6' ) )
) {
	horizon_storage_set_array( 'options_meta', 'single_style', 'style-6' );
}

do_action( 'horizon_action_prev_post_loading', $prev_post_loading, $prev_post_loading_type );

get_header();

while ( have_posts() ) {

	the_post();

	// Type of the prev/next post navigation
	if ( 'scroll' == $horizon_posts_navigation ) {
		$horizon_prev_post = get_previous_post( $horizon_prev_post_same_cat );  // Get post from same category
		if ( ! $horizon_prev_post && $horizon_prev_post_same_cat ) {
			$horizon_prev_post = get_previous_post( false );                    // Get post from any category
		}
		if ( ! $horizon_prev_post ) {
			$horizon_posts_navigation = 'links';
		}
	}

	// Override some theme options to display featured image, title and post meta in the dynamic loaded posts
	if ( $full_post_loading || ( $prev_post_loading && $horizon_prev_post ) ) {
		horizon_sc_layouts_showed( 'featured', false );
		horizon_sc_layouts_showed( 'title', false );
		horizon_sc_layouts_showed( 'postmeta', false );
	}

	// If related posts should be inside the content
	if ( strpos( $horizon_related_position, 'inside' ) === 0 ) {
		ob_start();
	}

	// Display post's content
	get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/content', 'single-' . horizon_get_theme_option( 'single_style' ) ), 'single-' . horizon_get_theme_option( 'single_style' ) );

	// If related posts should be inside the content
	if ( strpos( $horizon_related_position, 'inside' ) === 0 ) {
		$horizon_content = ob_get_contents();
		ob_end_clean();

		ob_start();
		do_action( 'horizon_action_related_posts' );
		$horizon_related_content = ob_get_contents();
		ob_end_clean();

		if ( ! empty( $horizon_related_content ) ) {
			$horizon_related_position_inside = max( 0, min( 9, horizon_get_theme_option( 'related_position_inside' ) ) );
			if ( 0 == $horizon_related_position_inside ) {
				$horizon_related_position_inside = mt_rand( 1, 9 );
			}

			$horizon_p_number         = 0;
			$horizon_related_inserted = false;
			$horizon_in_block         = false;
			$horizon_content_start    = strpos( $horizon_content, '<div class="post_content' );
			$horizon_content_end      = strrpos( $horizon_content, '</div>' );

			for ( $i = max( 0, $horizon_content_start ); $i < min( strlen( $horizon_content ) - 3, $horizon_content_end ); $i++ ) {
				if ( $horizon_content[ $i ] != '<' ) {
					continue;
				}
				if ( $horizon_in_block ) {
					if ( strtolower( substr( $horizon_content, $i + 1, 12 ) ) == '/blockquote>' ) {
						$horizon_in_block = false;
						$i += 12;
					}
					continue;
				} else if ( strtolower( substr( $horizon_content, $i + 1, 10 ) ) == 'blockquote' && in_array( $horizon_content[ $i + 11 ], array( '>', ' ' ) ) ) {
					$horizon_in_block = true;
					$i += 11;
					continue;
				} else if ( 'p' == $horizon_content[ $i + 1 ] && in_array( $horizon_content[ $i + 2 ], array( '>', ' ' ) ) ) {
					$horizon_p_number++;
					if ( $horizon_related_position_inside == $horizon_p_number ) {
						$horizon_related_inserted = true;
						$horizon_content = ( $i > 0 ? substr( $horizon_content, 0, $i ) : '' )
											. $horizon_related_content
											. substr( $horizon_content, $i );
					}
				}
			}
			if ( ! $horizon_related_inserted ) {
				if ( $horizon_content_end > 0 ) {
					$horizon_content = substr( $horizon_content, 0, $horizon_content_end ) . $horizon_related_content . substr( $horizon_content, $horizon_content_end );
				} else {
					$horizon_content .= $horizon_related_content;
				}
			}
		}

		horizon_show_layout( $horizon_content );
	}

	// Comments
	do_action( 'horizon_action_before_comments' );
	comments_template();
	do_action( 'horizon_action_after_comments' );

	// Related posts
	if ( 'below_content' == $horizon_related_position
		&& ( 'scroll' != $horizon_posts_navigation || horizon_get_theme_option( 'posts_navigation_scroll_hide_related' ) == 0 )
		&& ( ! $full_post_loading || horizon_get_theme_option( 'open_full_post_hide_related' ) == 0 )
	) {
		do_action( 'horizon_action_related_posts' );
	}

	// Post navigation: type 'scroll'
	if ( 'scroll' == $horizon_posts_navigation && ! $full_post_loading ) {
		?>
		<div class="nav-links-single-scroll"
			data-post-id="<?php echo esc_attr( get_the_ID( $horizon_prev_post ) ); ?>"
			data-post-link="<?php echo esc_attr( get_permalink( $horizon_prev_post ) ); ?>"
			data-post-title="<?php the_title_attribute( array( 'post' => $horizon_prev_post ) ); ?>"
			<?php do_action( 'horizon_action_nav_links_single_scroll_data', $horizon_prev_post ); ?>
		></div>
		<?php
	}
}

get_footer();
