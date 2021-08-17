<?php
if ( ! defined('ABSPATH') ) exit;

$wbg_publish_date_format    = isset( $wbgDetailSettings['wbg_publish_date_format'] ) ? $wbgDetailSettings['wbg_publish_date_format'] : 'full';
$wbg_display_isbn           = isset( $wbgDetailSettings['wbg_display_isbn'] ) ? $wbgDetailSettings['wbg_display_isbn'] : '';
$wbg_isbn_label             = isset( $wbgDetailSettings['wbg_isbn_label'] ) ? $wbgDetailSettings['wbg_isbn_label'] : 'ISBN';
$wbg_display_page           = isset( $wbgDetailSettings['wbg_display_page'] ) ? $wbgDetailSettings['wbg_display_page'] : '';
$wbg_page_label             = isset( $wbgDetailSettings['wbg_page_label'] ) ? $wbgDetailSettings['wbg_page_label'] : 'Pages';
$wbg_display_country        = isset( $wbgDetailSettings['wbg_display_country'] ) ? $wbgDetailSettings['wbg_display_country'] : '';
$wbg_country_label          = isset( $wbgDetailSettings['wbg_country_label'] ) ? $wbgDetailSettings['wbg_country_label'] : 'Country';
$wbg_display_language       = isset( $wbgDetailSettings['wbg_display_language'] ) ? $wbgDetailSettings['wbg_display_language'] : '';
$wbg_language_label         = isset( $wbgDetailSettings['wbg_language_label'] ) ? $wbgDetailSettings['wbg_language_label'] : 'Language';
$wbg_display_dimension      = isset( $wbgDetailSettings['wbg_display_dimension'] ) ? $wbgDetailSettings['wbg_display_dimension'] : '';
$wbg_dimension_label        = isset( $wbgDetailSettings['wbg_dimension_label'] ) ? $wbgDetailSettings['wbg_dimension_label'] : 'Dimension';
$wbg_display_filesize       = isset( $wbgDetailSettings['wbg_display_filesize'] ) ? $wbgDetailSettings['wbg_display_filesize'] : '';
$wbg_filesize_label         = isset( $wbgDetailSettings['wbg_filesize_label'] ) ? $wbgDetailSettings['wbg_filesize_label'] : 'File Size';
$wbg_display_download_button    = isset( $wbgDetailSettings['wbg_display_download_button'] ) ? $wbgDetailSettings['wbg_display_download_button'] : '';
$wbg_display_description    = isset( $wbgDetailSettings['wbg_display_description'] ) ? $wbgDetailSettings['wbg_display_description'] : '';
$wbg_description_label      = isset( $wbgDetailSettings['wbg_description_label'] ) ? $wbgDetailSettings['wbg_description_label'] : 'Description';
$wbg_author_info            = isset( $wbgDetailSettings['wbg_author_info'] ) ? $wbgDetailSettings['wbg_author_info'] : 1;
$wbg_author_label           = isset( $wbgDetailSettings['wbg_author_label'] ) ? $wbgDetailSettings['wbg_author_label'] : '';
$wbg_display_category       = isset( $wbgDetailSettings['wbg_display_category'] ) ? $wbgDetailSettings['wbg_display_category'] : 1;
$wbg_category_label         = isset( $wbgDetailSettings['wbg_category_label'] ) ? $wbgDetailSettings['wbg_category_label'] : '';
$wbg_display_publisher      = isset( $wbgDetailSettings['wbg_display_publisher'] ) ? $wbgDetailSettings['wbg_display_publisher'] : 1;
$wbg_publisher_label        = isset( $wbgDetailSettings['wbg_publisher_label'] ) ? $wbgDetailSettings['wbg_publisher_label'] : '';
$wbg_display_publish_date   = isset( $wbgDetailSettings['wbg_display_publish_date'] ) ? $wbgDetailSettings['wbg_display_publish_date'] : 1;
$wbg_publish_date_label     = isset( $wbgDetailSettings['wbg_publish_date_label'] ) ? $wbgDetailSettings['wbg_publish_date_label'] : '';
$wbg_display_sidebar        = isset( $wbgDetailSettings['wbg_display_sidebar'] ) ? $wbgDetailSettings['wbg_display_sidebar'] : 1;
?>
<div id="wph-wrap-all" class="wrap wbg-settings-page">
    
    <div class="settings-banner">
        <h2><?php _e('Book Details Settings', WBG_TXT_DOMAIN); ?>::</h2>
    </div>
    
    <?php 
    if ( $wbgShowDetailMessage ) { 
        $this->wbg_display_notification('success', 'Your information updated successfully.');
    } 
    ?>

    <div class="hmacs-wrap">

        <nav class="nav-tab-wrapper">
            <a href="?post_type=books&page=wbg-details-settings&tab=content" class="nav-tab <?php if ( $tab !== 'styles' ) { ?>nav-tab-active<?php } ?>"><?php _e('Content Settings', WBG_TXT_DOMAIN); ?></a>
            <a href="?post_type=books&page=wbg-details-settings&tab=styles" class="nav-tab <?php if ( $tab === 'styles' ) { ?>nav-tab-active<?php } ?>"><?php _e('Styles Settings', WBG_TXT_DOMAIN); ?></a>
        </nav>

        <div class="hmacs_personal_wrap hmacs_personal_help" style="width: 895px; float: left; margin-top: 5px;">

            <div class="tab-content">

                <?php 
                switch ( $tab ) {
                    case 'styles':
                        ?>
                        <h3><?php _e('Styles Settings :', WBG_TXT_DOMAIN); ?></h3>
                        <?php _e('Coming Soon', WBG_TXT_DOMAIN); ?>
                        <?php
                        break;
                    default:
                        ?>
                        <h3><?php _e('Content Settings :', WBG_TXT_DOMAIN); ?></h3>
                        <?php
                        include WBG_PATH . 'admin/view/partial/wbg-single-settings-content.php';
                        break;
                } 
                ?>

            </div>

        </div>

        <?php include_once('partial/admin-sidebar.php'); ?> 

    </div>

</div>