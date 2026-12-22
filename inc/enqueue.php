<?php


// define main namespace
namespace EpoxyDreamShop\Enqueue;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');




add_action( 'wp_enqueue_scripts' , '\EpoxyDreamShop\Enqueue\wp_enqueue_scripts' );
add_action( 'wp_enqueue_scripts' , '\EpoxyDreamShop\Enqueue\wp_enqueue_styles' );



function wp_enqueue_scripts() {

    $script_dir = '/assets/scripts';
    
    foreach ( glob( EPOXYDREAMSHOP_PLUGIN_DIR . "$script_dir/*.js") as $file ) {
        
        $key = basename( $file, '.js' );
        $script = basename( $file );


        wp_register_script( "epoxydreamshop-{$key}-script" , EPOXYDREAMSHOP_PLUGIN_URI . "$script_dir/$script" , ['jquery'] , WP_DEBUG ? filemtime( EPOXYDREAMSHOP_PLUGIN_DIR . "$script_dir/$script" ) : EPOXYDREAMSHOP_VERSION, true );
        
    }

    wp_enqueue_script( 'epoxydreamshop-searchbar-script' );
    wp_enqueue_script( 'epoxydreamshop-epoxydreamshop-script' );

    wp_localize_script( 'epoxydreamshop-searchbar-script', 'wp_ajax_obj', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'epoxydreamshop' )
    ));

}




function wp_enqueue_styles() {

    $style_dir = '/assets/styles';

    
    foreach ( glob( EPOXYDREAMSHOP_PLUGIN_DIR . "$style_dir/*.css") as $file ) {
        
        $key = basename( $file, '.css' );
        $style = basename( $file );

        wp_register_style( "epoxydreamshop-{$key}-style" , EPOXYDREAMSHOP_PLUGIN_URI . "$style_dir/$style" , [] , WP_DEBUG ? filemtime( EPOXYDREAMSHOP_PLUGIN_DIR . "$style_dir/$style" ) : EPOXYDREAMSHOP_VERSION );
        
    }

    // wp_enqueue_style( 'epoxydreamshop-graphik-font-style' );
    wp_enqueue_style( 'epoxydreamshop-fontawesome-style' );

    if( \EpoxyDreamShop\Functions\is_mobile() ) {
        wp_enqueue_style( 'epoxydreamshop-epoxydreamshop-mobile-style' );
    }
    else {
        wp_enqueue_style( 'epoxydreamshop-epoxydreamshop-style' );
    }
}