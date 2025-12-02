<?php
/**
 * The template to display Admin notices
 *
 * @package HORIZON
 * @since HORIZON 1.0.64
 */

$horizon_skins_url  = get_admin_url( null, 'admin.php?page=trx_addons_theme_panel#trx_addons_theme_panel_section_skins' );
$horizon_skins_args = get_query_var( 'horizon_skins_notice_args' );
?>
<div class="horizon_admin_notice horizon_skins_notice notice notice-info is-dismissible" data-notice="skins">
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
		<?php esc_html_e( 'New skins are available', 'horizon' ); ?>
	</h3>
	<?php

	// Description
	$horizon_total      = $horizon_skins_args['update'];	// Store value to the separate variable to avoid warnings from ThemeCheck plugin!
	$horizon_skins_msg  = $horizon_total > 0
							// Translators: Add new skins number
							? '<strong>' . sprintf( _n( '%d new version', '%d new versions', $horizon_total, 'horizon' ), $horizon_total ) . '</strong>'
							: '';
	$horizon_total      = $horizon_skins_args['free'];
	$horizon_skins_msg .= $horizon_total > 0
							? ( ! empty( $horizon_skins_msg ) ? ' ' . esc_html__( 'and', 'horizon' ) . ' ' : '' )
								// Translators: Add new skins number
								. '<strong>' . sprintf( _n( '%d free skin', '%d free skins', $horizon_total, 'horizon' ), $horizon_total ) . '</strong>'
							: '';
	$horizon_total      = $horizon_skins_args['pay'];
	$horizon_skins_msg .= $horizon_skins_args['pay'] > 0
							? ( ! empty( $horizon_skins_msg ) ? ' ' . esc_html__( 'and', 'horizon' ) . ' ' : '' )
								// Translators: Add new skins number
								. '<strong>' . sprintf( _n( '%d paid skin', '%d paid skins', $horizon_total, 'horizon' ), $horizon_total ) . '</strong>'
							: '';
	?>
	<div class="horizon_notice_text">
		<p>
			<?php
			// Translators: Add new skins info
			echo wp_kses_data( sprintf( __( "We are pleased to announce that %s are available for your theme", 'horizon' ), $horizon_skins_msg ) );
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
