<?php
/**
 * The template to display the copyright info in the footer
 *
 * @package HORIZON
 * @since HORIZON 1.0.10
 */

// Copyright area
?> 
<div class="footer_copyright_wrap
<?php
$horizon_copyright_scheme = horizon_get_theme_option( 'copyright_scheme' );
if ( ! empty( $horizon_copyright_scheme ) && ! horizon_is_inherit( $horizon_copyright_scheme  ) ) {
	echo ' scheme_' . esc_attr( $horizon_copyright_scheme );
}
?>
				">
	<div class="footer_copyright_inner">
		<div class="content_wrap">
			<div class="copyright_text">
			<?php
				$horizon_copyright = horizon_get_theme_option( 'copyright' );
			if ( ! empty( $horizon_copyright ) ) {
				// Replace {{Y}} or {Y} with the current year
				$horizon_copyright = str_replace( array( '{{Y}}', '{Y}' ), date( 'Y' ), $horizon_copyright );
				// Replace {{...}} and ((...)) on the <i>...</i> and <b>...</b>
				$horizon_copyright = horizon_prepare_macros( $horizon_copyright );
				// Display copyright
				echo wp_kses( nl2br( $horizon_copyright ), 'horizon_kses_content' );
			}
			?>
			</div>
		</div>
	</div>
</div>
