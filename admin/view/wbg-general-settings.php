<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="wph-wrap-all" class="wrap wbg-settings-page">

    <div class="settings-banner">
        <h2><?php _e('Books Gallery Settings', WBG_TXT_DOMAIN); ?></h2>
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