<style type="text/css">
    .wbg-details-summary span a.wbg-btn {
        background: <?php esc_html_e( $wbg_download_btn_color ); ?> !important;
        color: <?php esc_html_e( $wbg_download_btn_font_color ); ?> !important;
    }

    #wbg-book-single-section {
        width: 100%;
        margin: 80px auto;
        /*
        display: grid;
        grid-template-columns: auto 300px;
        grid-gap: 10px;
        */
        min-height: 100px;
    }

    .wbg-details-wrapper {
        padding-right: 40px;
        margin: 60px auto;
        float: left;
        width: -webkit-calc(100% - 300px);
        width:    -moz-calc(100% - 300px);
        width:         calc(100% - 300px);
    }

    .wbg-sidebar-right {
        float: left;
        width: 300px;
    }

    @media only screen and (max-width: 500px) {
        .wbg-details-wrapper {
            display: block;
            width: 100%;
            float: none;
        }
        .wbg-sidebar-right {
            display: block;
            width: 300px;
            margin: 0 auto;
            float: none;
        }
    }

</style>