<?php


// define main namespace
namespace EpoxyDreamShop\Cookies;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');


// Can decode the json cookie - json_decode( stripslashes( $cookie ) );



add_action( 'init' , '\EpoxyDreamShop\Cookies\init' );




function init() {
    global $epoxydreamshop;

    if ( !is_object( $epoxydreamshop ) || empty( $epoxydreamshop ) || !property_exists( $epoxydreamshop , 'defaults' ) ) {
        die('Main object missing or damaged!');
    }

    $epoxydreamshop->reload_counter = 0;

    $json = (object)[];
    
    $cookies = [
        'screen_size'               => $epoxydreamshop->defaults->screen_size,
        'cookies_allowed'           => 0,
        'advert_showed'             => 0,
        'advert_closing_count'      => 0,
        'posts_per_page'            => $epoxydreamshop->defaults->shop_settings->posts_per_page,
        'onsale'                    => $epoxydreamshop->defaults->shop_settings->onsale,
        'layout'                    => $epoxydreamshop->defaults->shop_settings->layout,
        'orderby'                   => $epoxydreamshop->defaults->shop_settings->orderby,
        'ordering'                  => $epoxydreamshop->defaults->shop_settings->ordering,
        'price_filter'              => $epoxydreamshop->defaults->shop_settings->price_filter,
        'minprice'                  => $epoxydreamshop->defaults->shop_settings->minprice,
        'maxprice'                  => $epoxydreamshop->defaults->shop_settings->maxprice,
    ];

    if ( isset( $_COOKIE['epoxydreamshop'] ) ) {
        $json = json_decode( stripslashes( $_COOKIE['epoxydreamshop'] ) );
    }    

    foreach( $cookies as $name => $value ) {
        if( !property_exists( $json , $name ) ) {
            $json->$name = $value;
            $epoxydreamshop->reload_counter++;
        }
    }

    if ( $epoxydreamshop->reload_counter > 0 ) {
        setcookie( 'epoxydreamshop' , json_encode($json) , strtotime('+1 day') , COOKIEPATH ? COOKIEPATH : '/' , COOKIE_DOMAIN , is_ssl() , true );
    }

}