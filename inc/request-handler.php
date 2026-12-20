<?php


// define main namespace
namespace EpoxyDreamShop\RequestHandler;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');




if ( is_admin() ) {
    return;
}


$init_action_hooks = [
    'media_query'              => 100,
    'reload_page'              => 200,
];



foreach( $init_action_hooks as $function => $priority ) {
    add_action( 'init' , "\EpoxyDreamShop\RequestHandler\\$function" , $priority );
}




function media_query() {
    global $epoxydreamshop;


    if ( !is_object( $epoxydreamshop ) || !property_exists( $epoxydreamshop , 'defaults' ) ) {
        return;
    }


    if ( !isset( $_POST[ 'epoxydreamshop-screen-size' ] ) ) {
        return;
    }

    $value = $_POST[ 'epoxydreamshop-screen-size' ];
    
    if ( isset( $_COOKIE['epoxydreamshop'] ) ) {
        $json = json_decode( stripslashes( $_COOKIE['epoxydreamshop'] ) );
        $json->screen_size = $value;
        setcookie( 'epoxydreamshop' , json_encode($json) , strtotime('+1 day') , COOKIEPATH ? COOKIEPATH : '/' , COOKIE_DOMAIN , is_ssl() , true );
    }

    // setcookie( 'eds_screen_size' , $value , strtotime('+1 day') , COOKIEPATH ? COOKIEPATH : '/' , COOKIE_DOMAIN , is_ssl() , true );
    $epoxydreamshop->screen_size = $value;
    
    unset( $_POST[ 'epoxydreamshop-screen-size' ] );
    
    $epoxydreamshop->reload_counter++;
}




function reload_page() {
    global $epoxydreamshop;


    if ( !is_object( $epoxydreamshop ) || !property_exists( $epoxydreamshop , 'defaults' ) ) {
        return;
    }

    if ( $epoxydreamshop->reload_counter > 0 ) {
        \EpoxyDreamShop\Functions\page_reload();
    }
}