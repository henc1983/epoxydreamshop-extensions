<?php

/**
 * Plugin Name: EpoxyDreamShop Extensions
 * Plugin URI: https://makaihenrik.hu/
 * Description: Wordpress extensions, custom elements and settings for Oxygen 6
 * Author: Makai Henrik
 * Author URI: https://makaihenrik.hu/
 * License: GPLv2
 * Text Domain: epoxydreamshop
 * Domain Path: /languages/
 * Version: 1.0.6
 */


namespace EpoxyDreamShop;



define( 'EPOXYDREAMSHOP_VERSION' , '1.0.6' );
define( 'EPOXYDREAMSHOP_PLUGIN_DIR' , untrailingslashit( plugin_dir_path( __FILE__ ) ) );
define( 'EPOXYDREAMSHOP_PLUGIN_URI' , untrailingslashit( plugin_dir_url( __FILE__ ) ) );



if( is_admin() ) {
    require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/admin/template_functions.php';
    require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/admin/admin.php';
}


require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/defaults.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/global-values.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/functions.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/cookies.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/request-handler.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/snippets.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/oxygen-elements.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/shortcodes.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/template-functions.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/template-hooks.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/pre-get-posts.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/enqueue.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/ajax.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/fragments.php';
require_once EPOXYDREAMSHOP_PLUGIN_DIR . '/inc/update.php';