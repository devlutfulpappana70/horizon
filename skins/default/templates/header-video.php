<?php
/**
 * The template to display the background video in the header
 *
 * @package HORIZON
 * @since HORIZON 1.0.14
 */
$horizon_header_video = horizon_get_header_video();
$horizon_embed_video  = '';
if ( ! empty( $horizon_header_video ) && ! horizon_is_from_uploads( $horizon_header_video ) ) {
	if ( horizon_is_youtube_url( $horizon_header_video ) && preg_match( '/[=\/]([^=\/]*)$/', $horizon_header_video, $matches ) && ! empty( $matches[1] ) ) {
		?><div id="background_video" data-youtube-code="<?php echo esc_attr( $matches[1] ); ?>"></div>
		<?php
	} else {
		?>
		<div id="background_video"><?php horizon_show_layout( horizon_get_embed_video( $horizon_header_video ) ); ?></div>
		<?php
	}
}
