<?php
$wbgShowGeneralMessage = false;

if ( isset( $_POST['updateGeneralSettings'] ) ) {

    $wbg_gallary_settings_posts = $_POST;
    
    $wbg_gallary_settings_params = array(

        'wbg_gallary_column'        => ( isset( $_POST['wbg_gallary_column'] ) && filter_var( $_POST['wbg_gallary_column'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_gallary_column'] : 3,
        'wbg_gallary_column_mobile' => ( isset( $_POST['wbg_gallary_column_mobile'] ) && filter_var( $_POST['wbg_gallary_column_mobile'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_gallary_column_mobile'] : 1,
        'wbg_gallary_sorting'       => ( isset( $_POST['wbg_gallary_sorting'] ) && filter_var( $_POST['wbg_gallary_sorting'], FILTER_SANITIZE_STRING ) ) ? $_POST['wbg_gallary_sorting'] : 'title',
        'wbg_details_is_external'   => ( isset( $_POST['wbg_details_is_external'] ) && filter_var( $_POST['wbg_details_is_external'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_details_is_external'] : '',
        'wbg_title_length'          => ( isset( $_POST['wbg_title_length'] ) && filter_var( $_POST['wbg_title_length'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_title_length'] : 4,
        'wbg_display_details_page'  => ( isset( $_POST['wbg_display_details_page'] ) && filter_var( $_POST['wbg_display_details_page'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_details_page'] : '',
        'wbg_display_category'      => ( isset( $_POST['wbg_display_category'] ) && filter_var( $_POST['wbg_display_category'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_category'] : '',
        'wbg_cat_label_txt'         => ( sanitize_text_field($_POST['wbg_cat_label_txt']) != '' ) ? sanitize_text_field( $_POST['wbg_cat_label_txt'] ) : '',
        'wbg_display_author'        => ( isset( $_POST['wbg_display_author'] ) && filter_var( $_POST['wbg_display_author'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_author'] : '',
        'wbg_author_label_txt'      => ( sanitize_text_field($_POST['wbg_author_label_txt']) != '' ) ? sanitize_text_field( $_POST['wbg_author_label_txt'] ) : '',
        'wbg_display_description'   => ( isset( $_POST['wbg_display_description'] ) && filter_var( $_POST['wbg_display_description'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_description'] : '',
        'wbg_description_length'    => ( isset( $_POST['wbg_description_length'] ) && filter_var( $_POST['wbg_description_length'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_description_length'] : 20,
        'wbg_display_buynow'        => ( isset( $_POST['wbg_display_buynow'] ) && filter_var( $_POST['wbg_display_buynow'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_buynow'] : '',
        'wbg_buynow_btn_txt'        => ( sanitize_text_field( $_POST['wbg_buynow_btn_txt'] ) != '' ) ? sanitize_text_field( $_POST['wbg_buynow_btn_txt'] ) : '',
        'wbg_books_order'           => isset( $_POST['wbg_books_order'] ) && filter_var( $_POST['wbg_books_order'], FILTER_SANITIZE_STRING ) ? $_POST['wbg_books_order'] : 'ASC',
        'wbg_book_cover_width'      => isset( $_POST['wbg_book_cover_width'] ) && filter_var( $_POST['wbg_book_cover_width'], FILTER_SANITIZE_STRING ) ? $_POST['wbg_book_cover_width'] : 'default',
        'wbg_book_image_animation'  => isset( $_POST['wbg_book_image_animation'] ) && filter_var( $_POST['wbg_book_image_animation'], FILTER_SANITIZE_STRING ) ? $_POST['wbg_book_image_animation'] : '',
        'wbg_display_total_books'   => ( isset( $_POST['wbg_display_total_books'] ) && filter_var( $_POST['wbg_display_total_books'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_display_total_books'] : '',
    );

    $wbgGeneralSettingsInfo = apply_filters( 'wbg_gallary_settings', $wbg_gallary_settings_params, $wbg_gallary_settings_posts );
    
    $wbgShowGeneralMessage = update_option( 'wbg_general_settings', serialize( $wbgGeneralSettingsInfo ) );
}

if( isset( $_POST['updateGeneralStyles'] ) ) {
    
    $wbgGeneralStylesInfo = array(
        
        'wbg_loop_book_border_color'    => isset( $_POST['wbg_loop_book_border_color'] ) ? sanitize_text_field( $_POST['wbg_loop_book_border_color'] ) : '#DDDDDD',
        'wbg_loop_book_bg_color'        => isset( $_POST['wbg_loop_book_bg_color'] ) ? sanitize_text_field( $_POST['wbg_loop_book_bg_color'] ) : '#FFFFFF',
        'wbg_download_btn_color'        => isset( $_POST['wbg_download_btn_color'] ) ? sanitize_text_field( $_POST['wbg_download_btn_color'] ) : '#0274be',
        'wbg_download_btn_font_color'   => isset( $_POST['wbg_download_btn_font_color'] ) ? sanitize_text_field( $_POST['wbg_download_btn_font_color'] ) : '#FFFFFF',
        'wbg_title_color'               => isset( $_POST['wbg_title_color'] ) ? sanitize_text_field( $_POST['wbg_title_color'] ) : '#242424',
        'wbg_title_hover_color'         => isset( $_POST['wbg_title_hover_color'] ) ? sanitize_text_field( $_POST['wbg_title_hover_color'] ) : '#999999',
        'wbg_title_font_size'           => ( isset( $_POST['wbg_title_font_size'] ) && filter_var( $_POST['wbg_title_font_size'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_title_font_size'] : 12,
        'wbg_description_color'         => isset( $_POST['wbg_description_color'] ) ? sanitize_text_field( $_POST['wbg_description_color'] ) : '#242424',
        'wbg_description_font_size'     => ( isset( $_POST['wbg_description_font_size'] ) && filter_var( $_POST['wbg_description_font_size'], FILTER_SANITIZE_NUMBER_INT ) ) ? $_POST['wbg_description_font_size'] : 12,
    );
    
    $wbgShowGeneralMessage = update_option( 'wbg_general_styles', serialize( $wbgGeneralStylesInfo ) );
}

$wbgGeneralSettings         = stripslashes_deep( unserialize( get_option('wbg_general_settings') ) );
$wbg_gallary_column         = isset( $wbgGeneralSettings['wbg_gallary_column'] ) ? $wbgGeneralSettings['wbg_gallary_column'] : 3;
$wbg_book_cover_width       = isset( $wbgGeneralSettings['wbg_book_cover_width'] ) ? $wbgGeneralSettings['wbg_book_cover_width'] : 'default';
$wbg_book_image_animation   = isset( $wbgGeneralSettings['wbg_book_image_animation'] ) ? $wbgGeneralSettings['wbg_book_image_animation'] : '';
$wbg_gallary_column_mobile  = isset( $wbgGeneralSettings['wbg_gallary_column_mobile'] ) ? $wbgGeneralSettings['wbg_gallary_column_mobile'] : 1;
$wbg_gallary_sorting        = isset( $wbgGeneralSettings['wbg_gallary_sorting'] ) ? $wbgGeneralSettings['wbg_gallary_sorting'] : 'title';
$wbg_title_length           = isset( $wbgGeneralSettings['wbg_title_length'] ) ? $wbgGeneralSettings['wbg_title_length'] : 4;
$wbg_display_details_page   = isset( $wbgGeneralSettings['wbg_display_details_page'] ) ? $wbgGeneralSettings['wbg_display_details_page'] : '1';
$wbg_display_category       = isset( $wbgGeneralSettings['wbg_display_category'] ) ? $wbgGeneralSettings['wbg_display_category'] : '1';
$wbg_display_author         = isset( $wbgGeneralSettings['wbg_display_author'] ) ? $wbgGeneralSettings['wbg_display_author'] : '1';
$wbg_display_description    = isset( $wbgGeneralSettings['wbg_display_description'] ) ? $wbgGeneralSettings['wbg_display_description'] : '1';
$wbg_description_length     = isset( $wbgGeneralSettings['wbg_description_length'] ) ? $wbgGeneralSettings['wbg_description_length'] : 20;
$wbg_display_buynow         = isset( $wbgGeneralSettings['wbg_display_buynow'] ) ? $wbgGeneralSettings['wbg_display_buynow'] : '1';
$wbg_buynow_btn_txt         = isset( $wbgGeneralSettings['wbg_buynow_btn_txt'] ) ? $wbgGeneralSettings['wbg_buynow_btn_txt'] : '';
$wbg_books_order            = isset( $wbgGeneralSettings['wbg_books_order'] ) ? $wbgGeneralSettings['wbg_books_order'] : 'ASC';
$wbg_display_total_books    = isset( $wbgGeneralSettings['wbg_display_total_books'] ) ? $wbgGeneralSettings['wbg_display_total_books'] : '';
$wbg_details_is_external    = isset( $wbgGeneralSettings['wbg_details_is_external'] ) ? $wbgGeneralSettings['wbg_details_is_external'] : 1;
$wbg_cat_label_txt          = isset( $wbgGeneralSettings['wbg_cat_label_txt'] ) ? $wbgGeneralSettings['wbg_cat_label_txt'] : '';
$wbg_author_label_txt       = isset( $wbgGeneralSettings['wbg_author_label_txt'] ) ? $wbgGeneralSettings['wbg_author_label_txt'] : '';

// Styling
$wbgGeneralStyling          = stripslashes_deep( unserialize( get_option('wbg_general_styles') ) );
$wbg_loop_book_border_color = isset( $wbgGeneralStyling['wbg_loop_book_border_color'] ) ? $wbgGeneralStyling['wbg_loop_book_border_color'] : '#DDDDDD';
$wbg_loop_book_bg_color     = isset( $wbgGeneralStyling['wbg_loop_book_bg_color'] ) ? $wbgGeneralStyling['wbg_loop_book_bg_color'] : '#FFFFFF';
$wbg_download_btn_color     = isset( $wbgGeneralStyling['wbg_download_btn_color'] ) ? $wbgGeneralStyling['wbg_download_btn_color'] : '#0274be';
$wbg_download_btn_font_color    = isset( $wbgGeneralStyling['wbg_download_btn_font_color'] ) ? $wbgGeneralStyling['wbg_download_btn_font_color'] : '#FFFFFF';
$wbg_title_color            = isset( $wbgGeneralStyling['wbg_title_color'] ) ? $wbgGeneralStyling['wbg_title_color'] : '#242424';
$wbg_title_hover_color      = isset( $wbgGeneralStyling['wbg_title_hover_color'] ) ? $wbgGeneralStyling['wbg_title_hover_color'] : '#999999';
$wbg_title_font_size        = isset( $wbgGeneralStyling['wbg_title_font_size'] ) ? $wbgGeneralStyling['wbg_title_font_size'] : 12;
$wbg_description_color      = isset( $wbgGeneralStyling['wbg_description_color'] ) ? $wbgGeneralStyling['wbg_description_color'] : '#242424';
$wbg_description_font_size  = isset( $wbgGeneralStyling['wbg_description_font_size'] ) ? $wbgGeneralStyling['wbg_description_font_size'] : 12;
?>

<div id="wph-wrap-all" class="wrap wbg-settings-page">

    <div class="settings-banner">
        <h2><?php esc_html_e('Books Gallery Settings', WBG_TXT_DOMAIN); ?></h2>
    </div>

    <?php 
    if ( $wbgShowGeneralMessage ) { 
        $this->wbg_display_notification('success', 'Your information updated successfully.'); 
    } 
    ?>

    <div class="hmacs-wrap">

        <nav class="nav-tab-wrapper">
            <a href="?post_type=books&page=wbg-general-settings&tab=content" class="nav-tab <?php if ( $tab !== 'styles' ) { ?>nav-tab-active<?php } ?>"><?php _e('Content Settings', WBG_TXT_DOMAIN); ?></a>
            <a href="?post_type=books&page=wbg-general-settings&tab=styles" class="nav-tab <?php if ( $tab === 'styles' ) { ?>nav-tab-active<?php } ?>"><?php _e('Styles Settings', WBG_TXT_DOMAIN); ?></a>
        </nav>

        <div class="hmacs_personal_wrap hmacs_personal_help" style="width: 845px; float: left; margin-top: 5px;">
            
            <div class="tab-content">
                <?php 
                switch ( $tab ) {
                    case 'styles':
                        ?>
                        <h3><?php _e('Styles Settings :', WBG_TXT_DOMAIN); ?></h3>
                        <?php
                        include_once WBG_PATH . 'admin/view/partial/wbg-general-settings-styles.php';
                        break;

                    default:
                        ?>
                        <h3><?php _e('Content Settings :', WBG_TXT_DOMAIN); ?></h3>
                        <?php
                        include_once WBG_PATH . 'admin/view/partial/wbg-general-settings-content.php';
                        break;
                } 
                ?>
            </div>
        </div>

        <?php include_once('partial/admin-sidebar.php'); ?> 

    </div>

</div>