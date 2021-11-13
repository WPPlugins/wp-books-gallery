<?php

if ( !defined( 'ABSPATH' ) ) {
    exit;
}
/**
*	Master Class: Front
*/
class WBG_Front
{
    use 
        Wbg_Core,
        Wbg_Gallery_Settings_Content,
        Wbg_Search_Content_Settings,
        Wbg_Search_Styles_Settings,
        Wbg_Single_Content_Settings
    ;
    private  $wbg_version ;
    function __construct( $version )
    {
        $this->wbg_version = $version;
        $this->wbg_assets_prefix = substr( WBG_PRFX, 0, -1 ) . '-';
    }
    
    function wbg_front_assets()
    {
        wp_enqueue_style(
            $this->wbg_assets_prefix . 'font-awesome',
            WBG_ASSETS . 'css/font-awesome/css/font-awesome.min.css',
            array(),
            $this->wbg_version,
            FALSE
        );
        wp_enqueue_style(
            'wbg-slick',
            WBG_ASSETS . 'css/slick.css',
            array(),
            $this->wbg_version,
            FALSE
        );
        wp_enqueue_style(
            'wbg-slick-theme',
            WBG_ASSETS . 'css/slick-theme.css',
            array(),
            $this->wbg_version,
            FALSE
        );
        wp_enqueue_style(
            'wbg-front',
            WBG_ASSETS . 'css/' . $this->wbg_assets_prefix . 'front.css',
            array(),
            $this->wbg_version,
            FALSE
        );
        if ( !wp_script_is( 'jquery' ) ) {
            wp_enqueue_script( 'jquery' );
        }
        wp_enqueue_script(
            'wbg-slick',
            WBG_ASSETS . 'js/slick.js',
            '',
            '2.4.20',
            TRUE
        );
        wp_enqueue_script(
            'wbg-front',
            WBG_ASSETS . 'js/wbg-front.js',
            array( 'jquery' ),
            $this->wbg_version,
            TRUE
        );
    }
    
    function wbg_load_shortcode()
    {
        add_shortcode( 'wp_books_gallery', array( $this, 'wbg_load_shortcode_view' ) );
    }
    
    function wbg_load_shortcode_view( $attr )
    {
        global  $wpdb, $post ;
        // Gallery Content
        $wpsdGallerySettingsContent = $this->wbg_get_gallery_settings_content();
        foreach ( $wpsdGallerySettingsContent as $gscKey => $gscValue ) {
            if ( isset( $wpsdGallerySettingsContent[$gscKey] ) ) {
                ${"" . $gscKey} = $gscValue;
            }
        }
        // Search Content
        $wbgSearchContent = $this->wbg_get_search_content_settings();
        foreach ( $wbgSearchContent as $sc_name => $sc_value ) {
            if ( isset( $wbgSearchContent[$sc_name] ) ) {
                ${"" . $sc_name} = $sc_value;
            }
        }
        // Search Styling
        $wbgSearchStyles = $this->wbg_get_search_styles_settings();
        foreach ( $wbgSearchStyles as $ss_name => $ss_value ) {
            if ( isset( $wbgSearchStyles[$ss_name] ) ) {
                ${"" . $ss_name} = $ss_value;
            }
        }
        $output = '';
        ob_start();
        include WBG_PATH . 'front/view/' . $this->wbg_assets_prefix . 'front-view.php';
        $output .= ob_get_clean();
        return $output;
    }
    
    function wbg_load_featured_view( $attr )
    {
        global  $post ;
        $output = '';
        ob_start();
        include WBG_PATH . 'front/view/featured-view.php';
        $output .= ob_get_clean();
        return $output;
    }
    
    function wbg_load_single_template( $template )
    {
        global  $post ;
        if ( 'books' === $post->post_type ) {
            return WBG_PATH . 'front/view/wbg-single-book.php';
        }
        return $template;
    }

}