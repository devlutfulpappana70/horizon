<?php
/* Image Hotspot by DevVN support functions
------------------------------------------------------------------------------- */

// Theme init priorities:
// 9 - register other filters (for installer, etc.)
if ( ! function_exists( 'horizon_devvn_image_hotspot_theme_setup9' ) ) {
	add_action( 'after_setup_theme', 'horizon_devvn_image_hotspot_theme_setup9', 9 );
	function horizon_devvn_image_hotspot_theme_setup9() {
		if ( is_admin() ) {
			add_filter( 'horizon_filter_tgmpa_required_plugins', 'horizon_devvn_image_hotspot_tgmpa_required_plugins' );
		}
	}
}

// Filter to add in the required plugins list
if ( ! function_exists( 'horizon_devvn_image_hotspot_tgmpa_required_plugins' ) ) {
	//Handler of the add_filter('horizon_filter_tgmpa_required_plugins',	'horizon_devvn_image_hotspot_tgmpa_required_plugins');
	function horizon_devvn_image_hotspot_tgmpa_required_plugins( $list = array() ) {
		if ( horizon_storage_isset( 'required_plugins', 'devvn-image-hotspot' ) && horizon_storage_get_array( 'required_plugins', 'devvn-image-hotspot', 'install' ) !== false ) {
			$list[] = array(
				'name'     => horizon_storage_get_array( 'required_plugins', 'devvn-image-hotspot', 'title' ),
				'slug'     => 'devvn-image-hotspot',
				'required' => false,
			);
		}
		return $list;
	}
}

// Check if this plugin installed and activated
if ( ! function_exists( 'horizon_exists_devvn_image_hotspot' ) ) {
	function horizon_exists_devvn_image_hotspot() {
        return defined( 'DEVVN_IHOTSPOT_DEV_MOD' );
	}
}
