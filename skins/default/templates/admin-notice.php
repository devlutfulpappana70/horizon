<?php
/**
 * The template to display Admin notices
 *
 * @package HORIZON
 * @since HORIZON 1.0.1
 */

$horizon_theme_slug = get_option( 'template' );
$horizon_theme_obj  = wp_get_theme( $horizon_theme_slug );
?>
<div class="horizon_admin_notice horizon_welcome_notice notice notice-info is-dismissible" data-notice="admin">
	<?php
	// Theme image
	$horizon_theme_img = horizon_get_file_url( 'screenshot.jpg' );
	if ( '' != $horizon_theme_img ) {
		?>
		<div class="horizon_notice_image"><img src="<?php echo esc_url( $horizon_theme_img ); ?>" alt="<?php esc_attr_e( 'Theme screenshot', 'horizon' ); ?>"></div>
		<?php
	}

	// Title
	?>
	<h3 class="horizon_notice_title">
		<?php
		echo esc_html(
			sprintf(
				// Translators: Add theme name and version to the 'Welcome' message
				__( 'Welcome to %1$s v.%2$s', 'horizon' ),
				$horizon_theme_obj->get( 'Name' ) . ( HORIZON_THEME_FREE ? ' ' . __( 'Free', 'horizon' ) : '' ),
				$horizon_theme_obj->get( 'Version' )
			)
		);
		?>
	</h3>
	<?php

	// Description
	?>
	<div class="horizon_notice_text">
		<p class="horizon_notice_text_description">
			<?php
			echo str_replace( '. ', '.<br>', wp_kses_data( $horizon_theme_obj->description ) );
			?>
		</p>
		<p class="horizon_notice_text_info">
			<?php
			echo wp_kses_data( __( 'Attention! Plugin "ThemeREX Addons" is required! Please, install and activate it!', 'horizon' ) );
			?>
		</p>
	</div>
	<?php

	// Buttons
	?>
	<div class="horizon_notice_buttons">
		<?php
		// Link to the page 'About Theme'
		?>
		<a href="<?php echo esc_url( admin_url() . 'themes.php?page=horizon_about' ); ?>" class="button button-primary"><i class="dashicons dashicons-nametag"></i> 
			<?php
			echo esc_html__( 'Install plugin "ThemeREX Addons"', 'horizon' );
			?>
		</a>
	</div>
</div>
