<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="wph-wrap-all" class="wrap wbg-search-panel-settings">
    
    <div class="settings-banner">
        <h2><i class="fa fa-cogs" aria-hidden="true"></i>&nbsp;<?php _e('Search Panel Settings', WBG_TXT_DOMAIN); ?></h2>
    </div>

    <?php 
        if ( $wbgShowMessage ) {
            $this->wbg_display_notification('success', 'Your information updated successfully.');
        }
    ?>

    <div class="hmacs-wrap">

        <nav class="nav-tab-wrapper">
            <a href="?post_type=books&page=wbg-search-panel-settings&tab=content" class="nav-tab <?php if ( $tab != 'styles' ) { ?>nav-tab-active<?php } ?>">
                <i class="fa fa-cog" aria-hidden="true"></i>&nbsp;<?php _e('Content', WBG_TXT_DOMAIN); ?>
            </a>
            <a href="?post_type=books&page=wbg-search-panel-settings&tab=styles" class="nav-tab <?php if ( $tab === 'styles' ) { ?>nav-tab-active<?php } ?>">
                <i class="fa fa-paint-brush" aria-hidden="true"></i>&nbsp;<?php _e('Styles', WBG_TXT_DOMAIN); ?>
            </a>
        </nav>

        <div class="hmacs_personal_wrap hmacs_personal_help" style="width: 75%; float: left;">
            
            <div class="tab-content">
                <?php 
                switch ( $tab ) {
                    case 'styles':
                        include WBG_PATH . 'admin/view/partial/search-styles-settings.php';
                        break;
                    default:
                        include WBG_PATH . 'admin/view/partial/search-content-settings.php';
                        break;
                } 
                ?>
            </div>
        </div>

        <?php include_once('partial/admin-sidebar.php'); ?> 

    </div>

</div>