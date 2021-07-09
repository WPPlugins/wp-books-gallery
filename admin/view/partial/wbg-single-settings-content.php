<?php if ( ! defined('ABSPATH') ) exit; ?>
<form name="wbg_detail_settings_form" role="form" class="form-horizontal" method="post" action="" id="wbg-detail-settings-form">
    <table class="wbg-details-settings-table">
        <tr class="wbg_author_info">
            <th scope="row" style="text-align: right;">
                <label for="wbg_author_info"><?php esc_html_e('Display Author:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="checkbox" name="wbg_author_info" class="wbg_author_info" id="wbg_author_info" value="1" <?php echo $wbg_author_info ? 'checked' : ''; ?>>
            </td>
            <th scope="row" style="text-align: right;">
                <label for="wbg_author_label"><?php esc_html_e('Author Label:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="text" name="wbg_author_label" class="medium-text" placeholder="<?php _e('Author', WBG_TXT_DOMAIN); ?>"
                    value="<?php esc_attr_e( $wbg_author_label ); ?>">
            </td>
        </tr>
        <tr class="wbg_display_category">
            <th scope="row" style="text-align: right;">
                <label for="wbg_display_category"><?php esc_html_e('Display Category:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="checkbox" name="wbg_display_category" id="wbg_display_category" class="wbg_display_category" value="1" <?php echo $wbg_display_category ? 'checked' : ''; ?>>
            </td>
            <th scope="row" style="text-align: right;">
                <label for="wbg_category_label"><?php esc_html_e('Category Label:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="text" name="wbg_category_label" class="medium-text" placeholder="<?php _e('Category', WBG_TXT_DOMAIN); ?>"
                    value="<?php esc_attr_e( $wbg_category_label ); ?>">
            </td>
        </tr>
        <tr class="wbg_display_publisher">
            <th scope="row" style="text-align: right;">
                <label for="wbg_display_publisher"><?php esc_html_e('Display Publisher:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="checkbox" name="wbg_display_publisher" id="wbg_display_publisher" class="wbg_display_publisher" value="1" <?php echo $wbg_display_publisher ? 'checked' : ''; ?>>
            </td>
            <th scope="row" style="text-align: right;">
                <label for="wbg_publisher_label"><?php esc_html_e('Publisher Label:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="text" name="wbg_publisher_label" class="medium-text" placeholder="<?php _e('Publisher', WBG_TXT_DOMAIN); ?>"
                    value="<?php esc_attr_e( $wbg_publisher_label ); ?>">
            </td>
        </tr>
        <tr class="wbg_display_publish_date">
            <th scope="row" style="text-align: right;">
                <label for="wbg_display_publish_date"><?php esc_html_e('Display Publish Date:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="checkbox" name="wbg_display_publish_date" id="wbg_display_publish_date" class="wbg_display_publish_date" value="1" <?php echo $wbg_display_publish_date ? 'checked' : ''; ?>>
            </td>
            <th scope="row" style="text-align: right;">
                <label for="wbg_publish_date_label"><?php esc_html_e('Publish Date Label:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="text" name="wbg_publish_date_label" class="medium-text" placeholder="<?php _e('Published', WBG_TXT_DOMAIN); ?>"
                    value="<?php esc_attr_e( $wbg_publish_date_label ); ?>">
            </td>
            <th scope="row" style="text-align: right;">
                <label for="wbg_publish_date_format"><?php esc_html_e('Date Format:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="radio" name="wbg_publish_date_format" id="wbg_publish_date_format_full" class="wbg_publish_date_format" value="full" <?php echo ( 'year' !== $wbg_publish_date_format ) ? 'checked' : ''; ?> >
                <label for="wbg_publish_date_format_full"><span></span><?php esc_html_e( 'Full', WBG_TXT_DOMAIN ); ?></label>
                    &nbsp;&nbsp;
                <input type="radio" name="wbg_publish_date_format" id="wbg_publish_date_format_year" class="wbg_publish_date_format" value="year" <?php echo ( 'year' === $wbg_publish_date_format ) ? 'checked' : ''; ?> >
                <label for="wbg_publish_date_format_year"><span></span><?php esc_html_e( 'Only Year', WBG_TXT_DOMAIN ); ?></label>
            </td>
        </tr>
        <tr class="wbg_display_isbn">
            <th scope="row" style="text-align: right;">
                <label for="wbg_display_isbn"><?php esc_html_e('Display ISBN:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="checkbox" name="wbg_display_isbn" id="wbg_display_isbn" class="wbg_display_isbn" value="1" <?php echo ( '1' === $wbg_display_isbn ) ? 'checked' : ''; ?> >
            </td>
            <th scope="row" style="text-align: right;">
                <label for="wbg_isbn_label"><?php esc_html_e('ISBN Label:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="text" name="wbg_isbn_label" placeholder="<?php _e('ISBN', WBG_TXT_DOMAIN); ?>" class="medium-text"
                    value="<?php echo esc_attr( $wbg_isbn_label ); ?>">
            </td>
        </tr>
        <tr class="wbg_display_page">
            <th scope="row" style="text-align: right;">
                <label for="wbg_display_page"><?php esc_html_e('Display Pages:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="checkbox" name="wbg_display_page" id="wbg_display_page" value="1" <?php echo ( '1' === $wbg_display_page ) ? 'checked' : ''; ?> >
            </td>
            <th scope="row" style="text-align: right;">
                <label for="wbg_page_label"><?php esc_html_e('Pages Label:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="text" name="wbg_page_label" placeholder="<?php _e('Pages', WBG_TXT_DOMAIN); ?>" class="medium-text"
                    value="<?php echo esc_attr( $wbg_page_label ); ?>">
            </td>
        </tr>
        <tr class="wbg_display_country">
            <th scope="row" style="text-align: right;">
                <label for="wbg_display_country"><?php esc_html_e('Display Country:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="checkbox" name="wbg_display_country" id="wbg_display_country" value="1" <?php echo ( '1' === $wbg_display_country ) ? 'checked' : ''; ?> >
            </td>
            <th scope="row" style="text-align: right;">
                <label for="wbg_country_label"><?php esc_html_e('Country Label:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="text" name="wbg_country_label" placeholder="<?php _e('Country', WBG_TXT_DOMAIN); ?>" class="medium-text"
                    value="<?php echo esc_attr( $wbg_country_label ); ?>">
            </td>
        </tr>
        <tr class="wbg_display_language">
            <th scope="row" style="text-align: right;">
                <label for="wbg_display_language"><?php esc_html_e('Display Language:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="checkbox" name="wbg_display_language" id="wbg_display_language" value="1" <?php echo ( '1' === $wbg_display_language ) ? 'checked' : ''; ?> >
            </td>
            <th scope="row" style="text-align: right;">
                <label for="wbg_language_label"><?php esc_html_e('Language Label:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="text" name="wbg_language_label" placeholder="<?php _e('Language', WBG_TXT_DOMAIN); ?>" class="medium-text"
                    value="<?php echo esc_attr( $wbg_language_label ); ?>">
            </td>
        </tr>
        <tr class="wbg_display_dimension">
            <th scope="row" style="text-align: right;">
                <label for="wbg_display_dimension"><?php esc_html_e('Display Dimension:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="checkbox" name="wbg_display_dimension" id="wbg_display_dimension" value="1" <?php echo ( '1' === $wbg_display_dimension ) ? 'checked' : ''; ?> >
            </td>
            <th scope="row" style="text-align: right;">
                <label for="wbg_dimension_label"><?php esc_html_e('Dimension Label:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="text" name="wbg_dimension_label" placeholder="<?php _e('Dimension', WBG_TXT_DOMAIN); ?>" class="medium-text"
                    value="<?php echo esc_attr( $wbg_dimension_label ); ?>">
            </td>
        </tr>
        <tr class="wbg_display_filesize">
            <th scope="row" style="text-align: right;">
                <label for="wbg_display_filesize"><?php esc_html_e('Display File Size:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="checkbox" name="wbg_display_filesize" id="wbg_display_filesize" value="1" <?php echo ( '1' === $wbg_display_filesize ) ? 'checked' : ''; ?> >
            </td>
            <th scope="row" style="text-align: right;">
                <label for="wbg_filesize_label"><?php esc_html_e('File Size Label:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="text" name="wbg_filesize_label" placeholder="<?php _e('File Size', WBG_TXT_DOMAIN); ?>" class="medium-text"
                    value="<?php echo esc_attr( $wbg_filesize_label ); ?>">
            </td>
        </tr>
        <tr class="wbg_display_download_button">
            <th scope="row" style="text-align: right;">
                <label for="wbg_display_download_button"><?php esc_html_e('Display Download / BuyNow Button:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="checkbox" name="wbg_display_download_button" id="wbg_display_download_button" value="1" <?php echo ( '1' === $wbg_display_download_button ) ? 'checked' : ''; ?> >
            </td>
        </tr>
        <tr class="wbg_display_description">
            <th scope="row" style="text-align: right;">
                <label for="wbg_display_description"><?php esc_html_e('Display Description:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="checkbox" name="wbg_display_description" id="wbg_display_description" value="1" <?php echo ( '1' === $wbg_display_description ) ? 'checked' : ''; ?> >
            </td>
            <th scope="row" style="text-align: right;">
                <label for="wbg_description_label"><?php esc_html_e('Description Label:', WBG_TXT_DOMAIN); ?></label>
            </th>
            <td>
                <input type="text" name="wbg_description_label" placeholder="<?php _e('Description', WBG_TXT_DOMAIN); ?>" class="medium-text"
                    value="<?php echo esc_attr( $wbg_description_label ); ?>">
            </td>
        </tr>
    </table>
    <p class="submit"><button id="updateDetailSettings" name="updateDetailSettings"
            class="button button-primary"><?php _e('Save Settings', WBG_TXT_DOMAIN); ?></button></p>
</form>