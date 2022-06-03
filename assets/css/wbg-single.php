<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<style type="text/css">
    .wbg-details-wrapper .wbg-details-summary .wbg-details-book-title {
        color: <?php esc_attr_e( $wbg_single_title_font_color ); ?>;
        font-size: <?php esc_attr_e( $wbg_single_title_font_size ); ?>px;
        line-height: <?php esc_attr_e( $wbg_single_title_font_size + 10 ); ?>px;;
    }
    .wbg-details-wrapper .wbg-details-summary .wbg-single-subtitle {
        color: <?php esc_attr_e( $wbg_single_subtitle_font_color ); ?> !important;
        font-size: <?php esc_attr_e( $wbg_single_subtitle_font_size ); ?>px !important;
    }
    .wbg-details-wrapper .wbg-details-summary span b,
    .wbg-details-description .wbg-details-description-title b {
        color: <?php esc_attr_e( $wbg_single_label_font_color ); ?>;
        font-size: <?php esc_attr_e( $wbg_single_label_font_size ); ?>px;
    }
    
    .wbg-details-wrapper .wbg-details-summary span,
    .wbg-details-wrapper .wbg-details-summary span a.wbg-single-link,
    .wbg-details-description .wbg-details-description-content p {
        color: <?php esc_attr_e( $wbg_single_info_font_color ); ?>;
        font-size: <?php esc_attr_e( $wbg_single_info_font_size ); ?>px;
    }
    .wbg-single-subtitle {
        margin-bottom: 10px;
        font-size: 18px;
        font-style: italic;
    }
    a.wbg-single-link {
        color: #242424;
        text-decoration: none;
    }
    a.wbg-single-link:hover {
        color: #CC0000;
    }
    .wbg-details-summary span a.wbg-btn,
    a.wbg-btn-back {
        background: <?php esc_attr_e( $wbg_download_btn_color ); ?> !important;
        color: <?php esc_attr_e( $wbg_download_btn_font_color ); ?> !important;
    }
    .wbg-details-wrapper .wbg-details-summary span b .fa {
        width: 25px;
        text-align: center;
    }

    @media only screen and (max-width: 1024px) and (min-width: 768px) {
        .wbg-details-wrapper {
            width: 100%;
            float: none;
            padding-right: 0;
        }
    }

    @media only screen and (max-width: 767px) {
        .wbg-details-wrapper {
            width: 100%;
            float: none;
            padding-right: 0;
        }
        .wbg-sidebar-right {
            display: block;
            width: 300px;
            margin: 0 auto;
        }
    }

</style>