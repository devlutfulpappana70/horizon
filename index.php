<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 * Learn more: //codex.wordpress.org/Template_Hierarchy
 *
 * @package HORIZON
 * @since HORIZON 1.0
 */

$horizon_template = apply_filters( 'horizon_filter_get_template_part', horizon_blog_archive_get_template() );

if ( ! empty( $horizon_template ) && 'index' != $horizon_template ) {

	get_template_part( $horizon_template );

} else {

	horizon_storage_set( 'blog_archive', true );

	get_header();

	if ( have_posts() ) {

		// Query params
		$horizon_stickies   = is_home()
								|| ( in_array( horizon_get_theme_option( 'post_type' ), array( '', 'post' ) )
									&& (int) horizon_get_theme_option( 'parent_cat' ) == 0
									)
										? get_option( 'sticky_posts' )
										: false;
		$horizon_post_type  = horizon_get_theme_option( 'post_type' );
		$horizon_args       = array(
								'blog_style'     => horizon_get_theme_option( 'blog_style' ),
								'post_type'      => $horizon_post_type,
								'taxonomy'       => horizon_get_post_type_taxonomy( $horizon_post_type ),
								'parent_cat'     => horizon_get_theme_option( 'parent_cat' ),
								'posts_per_page' => horizon_get_theme_option( 'posts_per_page' ),
								'sticky'         => horizon_get_theme_option( 'sticky_style' ) == 'columns'
															&& is_array( $horizon_stickies )
															&& count( $horizon_stickies ) > 0
															&& get_query_var( 'paged' ) < 1
								);

		horizon_blog_archive_start();

		do_action( 'horizon_action_blog_archive_start' );

		if ( is_author() ) {
			do_action( 'horizon_action_before_page_author' );
			get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/author-page' ) );
			do_action( 'horizon_action_after_page_author' );
		}

		if ( horizon_get_theme_option( 'show_filters' ) ) {
			do_action( 'horizon_action_before_page_filters' );
			horizon_show_filters( $horizon_args );
			do_action( 'horizon_action_after_page_filters' );
		} else {
			do_action( 'horizon_action_before_page_posts' );
			horizon_show_posts( array_merge( $horizon_args, array( 'cat' => $horizon_args['parent_cat'] ) ) );
			do_action( 'horizon_action_after_page_posts' );
		}

		do_action( 'horizon_action_blog_archive_end' );

		horizon_blog_archive_end();

	} else {

		if ( is_search() ) {
			get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/content', 'none-search' ), 'none-search' );
		} else {
			get_template_part( apply_filters( 'horizon_filter_get_template_part', 'templates/content', 'none-archive' ), 'none-archive' );
		}
	}

	get_footer();
}
