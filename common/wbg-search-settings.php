<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
* Trait: Search Settings
*/
trait Wbg_Search_Settings {

    protected function set_search_settings( $post ) {

        $wbgSearchSettingsParams = array(

            'wbg_author_info' => isset($_POST['wbg_author_info']) && filter_var($_POST['wbg_author_info'], FILTER_SANITIZE_NUMBER_INT) ? $_POST['wbg_author_info'] : '',
        );

        return update_option( 'wbg_search_settings', serialize( $wbgSearchSettingsParams ) );
    }

    protected function get_search_settings() {

		return stripslashes_deep( unserialize( get_option('wbg_search_settings') ) );
	}

    protected function get_search_items() {

        if ( get_option( 'wbgp_search_dad_list' ) ) {

            $searchItems = get_option( 'wbgp_search_dad_list' );

        } else {

            $searchItems = array( 'title', 'isbn', 'category', 'year', 'language',  'author', 'publisher' );
        }

        return apply_filters( 'wbg_search_items', $searchItems );
    }
}