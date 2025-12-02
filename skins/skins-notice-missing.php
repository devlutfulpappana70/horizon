<?php
/**
 * The template to display Admin notices
 *
 * @package HORIZON
 * @since HORIZON 1.98.0
 */

$horizon_skins_url   = get_admin_url( null, 'admin.php?page=trx_addons_theme_panel#trx_addons_theme_panel_section_skins' );
$horizon_active_skin = horizon_skins_get_active_skin_name();
?>
<div class="horizon_admin_notice horizon_skins_notice notice notice-error">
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
		<?php esc_html_e( 'Active skin is missing!', 'horizon' ); ?>
	</h3>
	<div class="horizon_notice_text">
		<p>
			<?php
			// Translators: Add a current skin name to the message
			echo wp_kses_data( sprintf( __( "Your active skin <b>'%s'</b> is missing. Usually this happens when the theme is updated directly through the server or FTP.", 'horizon' ), ucfirst( $horizon_active_skin ) ) );
			?>
		</p>
		<p>
			<?php
			echo wp_kses_data( __( "Please use only <b>'ThemeREX Updater v.1.6.0+'</b> plugin for your future updates.", 'horizon' ) );
			?>
		</p>
		<p>
			<?php
			echo wp_kses_data( __( "But no worries! You can re-download the skin via 'Skins Manager' ( Theme Panel - Theme Dashboard - Skins ).", 'horizon' ) );
			?>
		</p>
	</div>
	<?php

	// Buttons
	?>
	<div class="horizon_notice_buttons">
		<?php
		// Link to the theme dashboard page
		?>
		<a href="<?php echo esc_url( $horizon_skins_url ); ?>" class="button button-primary"><i class="dashicons dashicons-update"></i> 
			<?php
			// Translators: Add theme name
			esc_html_e( 'Go to Skins manager', 'horizon' );
			?>
		</a>
	</div>
</div>
