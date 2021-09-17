<?php
if ( ! defined('ABSPATH') ) exit;

include_once WBG_PATH . 'common/wbg-single-settings.php';
include_once WBG_PATH . 'common/wbg-search-settings.php';

/**
*	Front Master Class
*/
class WBG_Front {

	use Wbg_Core, Wbg_Gallery_Settings_Content, Wbg_Single_Settings, Wbg_Search_Settings;
	
	private $wbg_version;

	function __construct( $version ) {

		$this->wbg_version = $version;
		$this->wbg_assets_prefix = substr(WBG_PRFX, 0, -1) . '-';
	}
	
	function wbg_front_assets() {
		
		wp_enqueue_style(	'wbg-front-style',
							WBG_ASSETS . 'css/' . $this->wbg_assets_prefix . 'front-style.css',
							array(),
							$this->wbg_version,
							FALSE );

		if ( ! wp_script_is( 'jquery' ) ) {
			wp_enqueue_script('jquery');
		}
		
		wp_enqueue_script(  'wbg-front-script',
							WBG_ASSETS . 'js/wbg-front-script.js',
							array('jquery'),
							$this->wbg_version,
							TRUE );
	}

	function wbg_load_shortcode() {

		add_shortcode( 'wp_books_gallery', array( $this, 'wbg_load_shortcode_view' ) );
	}
	
	function wbg_load_shortcode_view( $attr ) {
		
		global $wpdb, $post;

		$wpsdGallerySettingsContent = $this->wbg_get_gallery_settings_content();
		//print_r( $wpsdGallerySettingsContent );
		foreach ( $wpsdGallerySettingsContent as $gscKey => $gscValue ) {
			
			if ( isset( $wpsdGallerySettingsContent[$gscKey] ) ) {

				${"" . $gscKey}  = $gscValue;
			
			}
		}

		$output = '';
		ob_start();
		include WBG_PATH . 'front/view/' . $this->wbg_assets_prefix . 'front-view.php';
		$output .= ob_get_clean();
		
		return $output;
	}

	function wbg_load_single_template( $template ) {
		
		global $post;
		
		if ( 'books' === $post->post_type  ) {

			return WBG_PATH . 'front/view/wbg-single-book.php';
		}

		return $template;
	}
}
?>