<?php
if ( ! defined( 'ABSPATH' ) ) exit;
/**
* Trait For Single Settings
*/
trait Wbg_Single_Settings {

    protected function set_single_settings( $post ) {

        $wbgSingleSettingsInfo = array(

            'wbg_author_info'           => isset($_POST['wbg_author_info']) && filter_var($_POST['wbg_author_info'], FILTER_SANITIZE_NUMBER_INT) ? $_POST['wbg_author_info'] : '',
            'wbg_author_label'          => sanitize_text_field($_POST['wbg_author_label']) != '' ? sanitize_text_field($_POST['wbg_author_label']) : 'Author',
            'wbg_display_category'      => isset($_POST['wbg_display_category']) && filter_var($_POST['wbg_display_category'], FILTER_SANITIZE_NUMBER_INT) ? $_POST['wbg_display_category'] : '',
            'wbg_category_label'        => sanitize_text_field($_POST['wbg_category_label']) != '' ? sanitize_text_field($_POST['wbg_category_label']) : 'Category',
            'wbg_display_publisher'     => isset($_POST['wbg_display_publisher']) && filter_var($_POST['wbg_display_publisher'], FILTER_SANITIZE_NUMBER_INT) ? $_POST['wbg_display_publisher'] : '',
            'wbg_publisher_label'       => sanitize_text_field($_POST['wbg_publisher_label']) != '' ? sanitize_text_field($_POST['wbg_publisher_label']) : 'Publisher',
            'wbg_display_publish_date'  => isset($_POST['wbg_display_publish_date']) && filter_var($_POST['wbg_display_publish_date'], FILTER_SANITIZE_NUMBER_INT) ? $_POST['wbg_display_publish_date'] : '',
            'wbg_publish_date_label'    => sanitize_text_field($_POST['wbg_publish_date_label']) != '' ? sanitize_text_field($_POST['wbg_publish_date_label']) : '',
            'wbg_publish_date_format'   => isset( $_POST['wbg_publish_date_format'] ) && filter_var( $_POST['wbg_publish_date_format'], FILTER_SANITIZE_STRING ) ? $_POST['wbg_publish_date_format'] : 'full',
            'wbg_display_isbn'          => ( isset( $_POST['wbg_display_isbn'] ) && filter_var( $_POST['wbg_display_isbn'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_isbn'] : '',
            'wbg_isbn_label'            => ( sanitize_text_field( $_POST['wbg_isbn_label'] ) != '' ) ? sanitize_text_field( $_POST['wbg_isbn_label'] ) : 'ISBN',
            'wbg_display_page'          => ( isset( $_POST['wbg_display_page'] ) && filter_var( $_POST['wbg_display_page'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_page'] : '',
            'wbg_page_label'            => ( sanitize_text_field( $_POST['wbg_page_label'] ) != '' ) ? sanitize_text_field( $_POST['wbg_page_label'] ) : 'Pages',
            'wbg_display_country'       => ( isset( $_POST['wbg_display_country'] ) && filter_var( $_POST['wbg_display_country'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_country'] : '',
            'wbg_country_label'         => ( sanitize_text_field( $_POST['wbg_country_label'] ) != '' ) ? sanitize_text_field( $_POST['wbg_country_label'] ) : 'Country',
            'wbg_display_language'      => ( isset( $_POST['wbg_display_language'] ) && filter_var( $_POST['wbg_display_language'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_language'] : '',
            'wbg_language_label'        => ( sanitize_text_field( $_POST['wbg_language_label'] ) != '' ) ? sanitize_text_field( $_POST['wbg_language_label'] ) : 'Language',
            'wbg_display_dimension'     => ( isset( $_POST['wbg_display_dimension'] ) && filter_var( $_POST['wbg_display_dimension'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_dimension'] : '',
            'wbg_dimension_label'       => ( sanitize_text_field( $_POST['wbg_dimension_label'] ) != '' ) ? sanitize_text_field( $_POST['wbg_dimension_label'] ) : 'Dimension',
            'wbg_display_filesize'      => ( isset( $_POST['wbg_display_filesize'] ) && filter_var( $_POST['wbg_display_filesize'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_filesize'] : '',
            'wbg_filesize_label'        => ( sanitize_text_field( $_POST['wbg_filesize_label'] ) != '' ) ? sanitize_text_field( $_POST['wbg_filesize_label'] ) : 'File Size',
            'wbg_display_download_button'   => ( isset( $_POST['wbg_display_download_button'] ) && filter_var( $_POST['wbg_display_download_button'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_download_button'] : '',
            'wbg_display_description'   => ( isset( $_POST['wbg_display_description'] ) && filter_var( $_POST['wbg_display_description'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_description'] : '',
            'wbg_description_label'     => ( sanitize_text_field( $_POST['wbg_description_label'] ) != '' ) ? sanitize_text_field( $_POST['wbg_description_label'] ) : 'Description',
            'wbg_display_sidebar'       => ( isset( $_POST['wbg_display_sidebar'] ) && filter_var( $_POST['wbg_display_sidebar'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_sidebar'] : '',
        );

        return update_option( 'wbg_detail_settings', serialize( $wbgSingleSettingsInfo ) );
    }

    protected function get_single_settings() {

		return stripslashes_deep( unserialize( get_option('wbg_detail_settings') ) );
	}
}