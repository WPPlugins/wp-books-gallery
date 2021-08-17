<?php 
/**
 * Template Name: Wbg Books Single
 *
 */

get_header();

// Gallery Settings Content
$wbgGeneralSettings         = stripslashes_deep( unserialize( get_option('wbg_general_settings') ) );
$wbg_buynow_btn_txt         = isset( $wbgGeneralSettings['wbg_buynow_btn_txt'] ) ? $wbgGeneralSettings['wbg_buynow_btn_txt'] : 'Download';
$wbg_details_is_external    = isset( $wbgGeneralSettings['wbg_details_is_external'] ) ? $wbgGeneralSettings['wbg_details_is_external'] : 1;

// Gallery Settings Styling
$wbgGeneralStyling            = stripslashes_deep( unserialize( get_option('wbg_general_styles') ) );
$wbg_download_btn_color       = isset( $wbgGeneralStyling['wbg_download_btn_color'] ) ? $wbgGeneralStyling['wbg_download_btn_color'] : '#0274be';
$wbg_download_btn_font_color    = isset( $wbgGeneralStyling['wbg_download_btn_font_color'] ) ? $wbgGeneralStyling['wbg_download_btn_font_color'] : '#FFFFFF';

// Detail Settings
$wbgDetailSettings	        = stripslashes_deep( unserialize( get_option('wbg_detail_settings') ) );
$wbgAuthorInfo              = isset( $wbgDetailSettings['wbg_author_info'] ) ? $wbgDetailSettings['wbg_author_info'] : 1;
$wbgAuthorLabel             = isset( $wbgDetailSettings['wbg_author_label'] ) ? $wbgDetailSettings['wbg_author_label'] : 'Author';
$wbgDisplayCategory         = isset($wbgDetailSettings['wbg_display_category']) ? $wbgDetailSettings['wbg_display_category'] : 1;
$wbgCategoryLabel           = ($wbgDetailSettings['wbg_category_label'] != '') ? $wbgDetailSettings['wbg_category_label'] : 'Category';
$wbgDisplayPublisher        = isset($wbgDetailSettings['wbg_display_publisher']) ? $wbgDetailSettings['wbg_display_publisher'] : 1;
$wbgPublisherLabel          = ($wbgDetailSettings['wbg_publisher_label'] != '') ? $wbgDetailSettings['wbg_publisher_label'] : 'Publisher';
$wbg_display_publish_date   = isset($wbgDetailSettings['wbg_display_publish_date']) ? $wbgDetailSettings['wbg_display_publish_date'] : 1;
$wbg_publish_date_label     = ($wbgDetailSettings['wbg_publish_date_label'] != '') ? $wbgDetailSettings['wbg_publish_date_label'] : 'Published';
$wbg_publish_date_format    = isset( $wbgDetailSettings['wbg_publish_date_format'] ) ? $wbgDetailSettings['wbg_publish_date_format'] : 'full';
$wbg_display_isbn           = isset( $wbgDetailSettings['wbg_display_isbn'] ) ? $wbgDetailSettings['wbg_display_isbn'] : '1';
$wbg_isbn_label             = isset( $wbgDetailSettings['wbg_isbn_label'] ) ? $wbgDetailSettings['wbg_isbn_label'] : 'ISBN';
$wbg_display_page           = isset( $wbgDetailSettings['wbg_display_page'] ) ? $wbgDetailSettings['wbg_display_page'] : '1';
$wbg_page_label             = isset( $wbgDetailSettings['wbg_page_label'] ) ? $wbgDetailSettings['wbg_page_label'] : 'Pages';
$wbg_display_country        = isset( $wbgDetailSettings['wbg_display_country'] ) ? $wbgDetailSettings['wbg_display_country'] : '1';
$wbg_country_label          = isset( $wbgDetailSettings['wbg_country_label'] ) ? $wbgDetailSettings['wbg_country_label'] : 'Country';
$wbg_display_language       = isset( $wbgDetailSettings['wbg_display_language'] ) ? $wbgDetailSettings['wbg_display_language'] : '1';
$wbg_language_label         = isset( $wbgDetailSettings['wbg_language_label'] ) ? $wbgDetailSettings['wbg_language_label'] : 'Language';
$wbg_display_dimension      = isset( $wbgDetailSettings['wbg_display_dimension'] ) ? $wbgDetailSettings['wbg_display_dimension'] : '1';
$wbg_dimension_label        = isset( $wbgDetailSettings['wbg_dimension_label'] ) ? $wbgDetailSettings['wbg_dimension_label'] : 'Dimension';
$wbg_display_filesize       = isset( $wbgDetailSettings['wbg_display_filesize'] ) ? $wbgDetailSettings['wbg_display_filesize'] : '1';
$wbg_filesize_label         = isset( $wbgDetailSettings['wbg_filesize_label'] ) ? $wbgDetailSettings['wbg_filesize_label'] : 'File Size';
$wbg_display_download_button    = isset( $wbgDetailSettings['wbg_display_download_button'] ) ? $wbgDetailSettings['wbg_display_download_button'] : '1';
$wbg_display_description    = isset( $wbgDetailSettings['wbg_display_description'] ) ? $wbgDetailSettings['wbg_display_description'] : '1';
$wbg_description_label      = isset( $wbgDetailSettings['wbg_description_label'] ) ? $wbgDetailSettings['wbg_description_label'] : 'Description';
$wbg_display_sidebar        = isset( $wbgDetailSettings['wbg_display_sidebar'] ) ? $wbgDetailSettings['wbg_display_sidebar'] : 1;

// Load Styling
include WBG_PATH . 'assets/css/wbg-single.php';
?>
<div class="wbg-book-single-section clearfix">

    <div class="wbg-details-column wbg-details-wrapper">

        <?php 
        if ( have_posts() ) {
            
            while ( have_posts() ) { 
                
                the_post(); 
                $wbgImgUrl = get_post_meta( $post->ID, 'wbgp_img_url', true );
                ?>
                <div class="wbg-details-image">
                    <?php
                    if ( $wbgImgUrl ) {
                        ?>
                        <img src="<?php echo esc_url( $wbgImgUrl ); ?>" alt="No Image Available">
                        <?php
                    }
                    else if ( has_post_thumbnail() ) {

                        $feat_image = wp_get_attachment_url( get_post_thumbnail_id( $post->ID ) );
                        ?>
                        <img src="<?php echo esc_url( $feat_image ); ?>" alt="<?php _e( 'No Image Available', WBG_TXT_DOMAIN ); ?>" width="300">
                        <?php
                    } else {
                    ?>
                        <img src="<?php echo esc_attr( WBG_ASSETS . 'img/noimage.jpg' ); ?>" alt="No Image Available">
                    <?php } ?>
                </div>
                <div class="wbg-details-summary">
                    <h5 class="wbg-details-book-title"><?php the_title(); ?></h5>
                    <?php 
                    if ( 1 == $wbgAuthorInfo ) { 
                        ?>
                        <span>
                            <b><?php esc_html_e( $wbgAuthorLabel ); ?>:</b>
                            <?php
                            $wbgAuthor = get_post_meta($post->ID, 'wbg_author', true);
                            if (!empty($wbgAuthor)) {
                                echo $wbgAuthor;
                            }
                            ?>
                        </span>
                        <?php 
                    } 
                    
                    if ( 1 == $wbgDisplayCategory ) { 
                        ?>
                        <span>
                            <b><?php echo esc_html( $wbgCategoryLabel ); ?>:</b>
                            <?php
                            $wbgCatArray = array();
                            $wbgCategory = wp_get_post_terms( $post->ID, 'book_category', array('fields' => 'all') );
                            foreach( $wbgCategory as $cat) {
                                $wbgCatArray[] = $cat->name . '';
                            }
                            echo implode( ', ', $wbgCatArray );
                            ?>
                        </span>
                        <?php 
                    } ?>
                    <?php if (1 == $wbgDisplayPublisher) { ?>
                    <span>
                        <b><?php echo esc_html($wbgPublisherLabel); ?>:</b>
                        <?php
                                    $wbgPublisher = get_post_meta($post->ID, 'wbg_publisher', true);
                                    if (!empty($wbgPublisher)) {
                                        echo $wbgPublisher;
                                    }
                                    ?>
                    </span>
                    <?php } ?>
                    <?php if ( 1 == intval( $wbg_display_publish_date ) ) { ?>
                    <span>
                        <b><?php echo esc_html($wbg_publish_date_label); ?>:</b>
                        <?php
                            $wbgPublished = get_post_meta($post->ID, 'wbg_published_on', true);
                            if( ! empty( $wbgPublished ) ) {
                                if( 'full' === $wbg_publish_date_format ) {
                                    echo date('d M, Y', strtotime( $wbgPublished ) );
                                } else {
                                    echo date('Y', strtotime( $wbgPublished ) );
                                }
                            }
                        ?>
                    </span>
                    <?php } ?>
                    <?php if ( '1' == $wbg_display_isbn ) { ?>
                        <span>
                            <b><?php echo esc_html( $wbg_isbn_label ); ?>:</b>
                            <?php
                                    $wbgIsbn = get_post_meta($post->ID, 'wbg_isbn', true);
                                    if (!empty($wbgIsbn)) {
                                        echo $wbgIsbn;
                                    }
                                    ?>
                        </span>
                    <?php } ?>
                    <?php if ( '1' == $wbg_display_page ) { ?>
                        <span>
                            <b><?php echo esc_html( $wbg_page_label ); ?>:</b>
                            <?php
                                    $wbgPages = get_post_meta($post->ID, 'wbg_pages', true);
                                    if ( ! empty( $wbgPages ) ) {
                                        esc_html_e( $wbgPages );
                                    }
                                    ?>
                        </span>
                    <?php } ?>
                    <?php if ( '1' == $wbg_display_country ) { ?>
                        <span>
                            <b><?php echo esc_html( $wbg_country_label ); ?>:</b>
                            <?php
                                    $wbgCountry = get_post_meta($post->ID, 'wbg_country', true);
                                    if (!empty($wbgCountry)) {
                                        echo $wbgCountry;
                                    }
                                    ?>
                        </span>
                    <?php } ?>
                    <?php if ( '1' == $wbg_display_language ) { ?>
                        <span>
                            <b><?php echo esc_html( $wbg_language_label ); ?>:</b>
                            <?php
                                    $wbgLanguage = get_post_meta($post->ID, 'wbg_language', true);
                                    if (!empty($wbgLanguage)) {
                                        echo $wbgLanguage;
                                    }
                                    ?>
                        </span>
                    <?php } ?>
                    <?php if ( '1' == $wbg_display_dimension ) { ?>
                        <span>
                            <b><?php echo esc_html( $wbg_dimension_label ); ?>:</b>
                            <?php
                                    $wbgDimension = get_post_meta($post->ID, 'wbg_dimension', true);
                                    if (!empty($wbgDimension)) {
                                        echo $wbgDimension;
                                    }
                                    ?>
                        </span>
                    <?php } ?>
                    <?php if ( '1' == $wbg_display_filesize ) { ?>
                        <span>
                            <b><?php echo esc_html( $wbg_filesize_label ); ?>:</b>
                            <?php
                                $wbgFilesize = get_post_meta($post->ID, 'wbg_filesize', true);
                                if ( ! empty( $wbgFilesize ) ) {
                                    echo $wbgFilesize;
                                }
                            ?>
                        </span>
                    <?php } ?>
                    
                    <?php do_action( 'wbg_front_single_load_custom_fields_data' ); ?>

                    <?php
                    $wbgPostTags = get_the_tags();
                    $wbgTagsSeparator = ' | ';
                    $wgbOutput = '';
                    if ( ! empty( $wbgPostTags ) ) {
                        $wgbOutput .= "<span><b>" . __('Tags', WBG_TXT_DOMAIN) . ":</b>";
                        foreach ( $wbgPostTags as $tag ) {
                            $wgbOutput .= '<a href="' . get_tag_link( $tag->term_id ) . '">' . $tag->name . '</a>' . $wbgTagsSeparator;
                        }
                        $wgbOutput .= '</span>';
                        echo trim( $wgbOutput, $wbgTagsSeparator );
                    }
                    ?>
                    <?php 
                    if ( '1' == $wbg_display_download_button ) { ?>
                        <?php
                        $wbgLink = get_post_meta($post->ID, 'wbg_download_link', true);
                        if ( $wbgLink !== '' ) {
                            if ( $wbg_buynow_btn_txt !== '' ) {
                            ?>
                            <span>
                                <a href="<?php echo esc_url( $wbgLink ); ?>" target="blank" class="button wbg-btn"><?php echo esc_html( $wbg_buynow_btn_txt ); ?></a>
                            </span>
                            <?php
                            }
                        } 
                    }
                    ?>
                </div>
                
                <div class="wbg-details-description">
                    <?php 
                    if ( $wbg_display_description ) {
                        if ( ! empty( get_the_content() ) ) { 
                            ?>
                            <div class="wbg-details-description-title">
                                <b><?php echo esc_html( $wbg_description_label ); ?>:</b>
                                <hr>
                            </div>
                            <div class="wbg-details-description-content">
                                <?php the_content(); ?>
                            </div>
                            <?php 
                        } 
                    } 
                    
                    if ( ! $wbg_details_is_external ) {
                        ?>
                        <a href="#" class="button wbg-btn-back" onclick="javascript:history.back()" style="padding:10px 15px;"><< <?php _e('Back', WBG_TXT_DOMAIN); ?></a>
                        <?php
                    }
                    ?>
                </div>
                
            <?php 
            }
        } 
        ?>
        
    </div>
    
    <?php
    if ( $wbg_display_sidebar ) {
        ?>
        <div class="wbg-details-column wbg-sidebar-right">
            <?php dynamic_sidebar(); ?>
        </div>
        <?php
    }
    ?>

</div>

<?php get_footer(); ?>