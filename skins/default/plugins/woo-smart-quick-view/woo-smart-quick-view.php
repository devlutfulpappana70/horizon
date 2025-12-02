<?php
/* WPC Smart Quick View for WooCommerce support functions
------------------------------------------------------------------------------- */

// Theme init priorities:
// 9 - register other filters (for installer, etc.)
if (!function_exists('horizon_quick_view_theme_setup9')) {
	add_action( 'after_setup_theme', 'horizon_quick_view_theme_setup9', 9 );
	function horizon_quick_view_theme_setup9() {
		if (horizon_exists_quick_view()) {
			add_action( 'wp_enqueue_scripts', 'horizon_quick_view_frontend_scripts', 1100 );
			add_filter( 'horizon_filter_merge_styles', 'horizon_quick_view_merge_styles' );
		}
		if (is_admin()) {
			add_filter( 'horizon_filter_tgmpa_required_plugins',		'horizon_quick_view_tgmpa_required_plugins' );
		}
	}
}

// Filter to add in the required plugins list
if ( !function_exists( 'horizon_quick_view_tgmpa_required_plugins' ) ) {
	function horizon_quick_view_tgmpa_required_plugins($list=array()) {
		if (horizon_storage_isset( 'required_plugins', 'woocommerce' ) && horizon_storage_get_array( 'required_plugins', 'woocommerce', 'install' ) !== false &&
			horizon_storage_isset('required_plugins', 'woo-smart-quick-view') && horizon_storage_get_array( 'required_plugins', 'woo-smart-quick-view', 'install' ) !== false) {
			$list[] = array(
				'name' 		=> horizon_storage_get_array('required_plugins', 'woo-smart-quick-view', 'title'),
				'slug' 		=> 'woo-smart-quick-view',
				'required' 	=> false
			);
		}
		return $list;
	}
}

// Check if plugin installed and activated
if ( !function_exists( 'horizon_exists_quick_view' ) ) {
	function horizon_exists_quick_view() {
		return function_exists('woosq_init');
	}
}

// Enqueue custom scripts
if ( ! function_exists( 'horizon_quick_view_frontend_scripts' ) ) {
	function horizon_quick_view_frontend_scripts() {
		if ( horizon_is_on( horizon_get_theme_option( 'debug_mode' ) ) ) {
			$horizon_url = horizon_get_file_url( 'plugins/woo-smart-quick-view/woo-smart-quick-view.css' );
			if ( '' != $horizon_url ) {
				wp_enqueue_style( 'horizon-woo-smart-quick-view', $horizon_url, array(), null );
			}
		}
	}
}

// Merge custom styles
if ( ! function_exists( 'horizon_quick_view_merge_styles' ) ) {
	function horizon_quick_view_merge_styles( $list ) {
		$list['plugins/woo-smart-quick-view/woo-smart-quick-view.css'] = true;
		return $list;
	}
}

// Add plugin-specific colors and fonts to the custom CSS
if ( horizon_exists_quick_view() ) {
	require_once horizon_get_file_dir( 'plugins/woo-smart-quick-view/woo-smart-quick-view-style.php' );
}


// One-click import support
//------------------------------------------------------------------------

// Check plugin in the required plugins
if ( !function_exists( 'horizon_quick_view_importer_required_plugins' ) ) {
    if (is_admin()) add_filter( 'trx_addons_filter_importer_required_plugins',	'horizon_quick_view_importer_required_plugins', 10, 2 );
    function horizon_quick_view_importer_required_plugins($not_installed='', $list='') {
        if (strpos($list, 'woo-smart-quick-view')!==false && !horizon_exists_quick_view() )
            $not_installed .= '<br>' . esc_html__('WPC Smart Quick View for WooCommerce', 'horizon');
        return $not_installed;
    }
}

// Set plugin's specific importer options
if ( !function_exists( 'horizon_quick_view_importer_set_options' ) ) {
    if (is_admin()) add_filter( 'trx_addons_filter_importer_options',	'horizon_quick_view_importer_set_options' );
    function horizon_quick_view_importer_set_options($options=array()) {
        if ( horizon_exists_quick_view() && in_array('woo-smart-quick-view', $options['required_plugins']) ) {
            $options['additional_options'][] = 'woosq_%';
        }
        return $options;
    }
}