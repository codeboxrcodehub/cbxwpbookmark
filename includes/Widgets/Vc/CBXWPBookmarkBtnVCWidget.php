<?php

namespace CBXWPBookmark\Widgets\Vc;

// Prevent direct file access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bookmark button widget for vc
 *
 * Class CBXWPBookmarkbtn_VCWidget
 */
class CBXWPBookmarkBtnVCWidget extends \WPBakeryShortCode {
	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'bakery_shortcode_mapping' ], 12 );
	}//end of constructor

	/**
	 * Get WPBakery parameter default configuration.
	 *
	 * Supports legacy and newer WPBakery versions.
	 *
	 * @param mixed $default Default value.
	 *
	 * @return array
	 * @since 2.0.12
	 */
	function vc_default_setting_compatibility( $param ) {
		// Set this to the first WPBakery version that supports settings.default.
		$settings_default_version = '9.0';

		$wpbakery_version = defined( 'WPB_VC_VERSION' )
			? WPB_VC_VERSION
			: '0';

		$default = isset( $param['default'] ) ? $param['default'] : '';
		if ( ! isset( $param['settings'] ) ) {
			$param['settings'] = [];
		}

		if ( version_compare( $wpbakery_version, $settings_default_version, '>=' ) ) {
			$param['settings']['default'] = $default;

		} else {
			$param['std'] = $default;
		}

		return $param;
	}//end method vc_default_setting_compatibility

	/**
	 * Element Mapping
	 */
	public function bakery_shortcode_mapping() {
		// Check WPBakery availability.
		if ( ! function_exists( 'vc_map' ) ) {
			return;
		}

		$params = [];

		$checkbox_params = [
			[
				"type"        => "dropdown",
				'admin_label' => true,
				"heading"     => esc_html__( "Show Count", 'cbxwpbookmark' ),
				"param_name"  => "show_count",
				'value'       => [
					esc_html__( 'Yes', 'cbxwpbookmark' ) => 1,
					esc_html__( 'No', 'cbxwpbookmark' )  => 0,
				],
				'default'         => 1,
			]
		];

		$checkbox_params = apply_filters('cbxwpbookmark_cbxwpbookmarkbtn_vc_params', $checkbox_params);

		foreach ($checkbox_params as $param) {
			$params[] = $this->vc_default_setting_compatibility($param);
		}

		// Map the block with vc_map()
		vc_map( [
			"name"        => esc_html__( "CBX Bookmark Button", 'cbxwpbookmark' ),
			"description" => esc_html__( "Bookmark button of CBX Bookmark", 'cbxwpbookmark' ),
			"base"        => "cbxwpbookmarkbtn",
			"icon"        => CBXWPBOOKMARK_ROOT_URL . 'assets/img/widget_icons/icon_btn.png',
			"category"    => esc_html__( 'CBX Bookmark Widgets', 'cbxwpbookmark' ),
			"params"      => $params
			]
		);
	}//end bakery_shortcode_mapping
}//end class CBXWPBookmarkBtnVCWidget