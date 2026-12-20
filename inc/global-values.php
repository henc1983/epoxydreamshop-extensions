<?php


// define main namespace
namespace EpoxyDreamShop\GlobalValues;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');



add_action( 'plugins_loaded' , '\EpoxyDreamShop\GlobalValues\set_global_values' );




function set_global_values() {

    $defaults = \EpoxyDreamShop\Defaults\get_defaults();
    
    $screen_size = $defaults->screen_size;

    $posts_per_page = $defaults->shop_settings->posts_per_page;
    $onsale = $defaults->shop_settings->onsale;
    $layout = $defaults->shop_settings->layout;
    $orderby = $defaults->shop_settings->orderby;
    $ordering = $defaults->shop_settings->ordering;
    $price_filter = $defaults->shop_settings->price_filter;
    $minprice = $defaults->shop_settings->minprice;
    $maxprice = $defaults->shop_settings->maxprice;

    if ( isset( $_COOKIE['epoxydreamshop'] ) ) {
        $json = json_decode( stripslashes( $_COOKIE['epoxydreamshop'] ) );
        
        $namespace = [ 
            'screen_size' => $screen_size,
            'posts_per_page' => $posts_per_page,
            'onsale' => $onsale,
            'layout' => $layout,
            'orderby' => $orderby,
            'ordering' => $ordering,
            'price_filter' => $price_filter,
            'minprice' => $minprice,
            'maxprice' => $maxprice,
            ];

        foreach( $namespace as $name => $var) {
            if( is_object( $json ) && property_exists( $json , $name ) ) {
                $var = $json->$name;
            }
        }

        $screen_size        = $json->screen_size;
        $posts_per_page     = $json->posts_per_page;
        $onsale             = $json->onsale;
        $layout             = $json->layout;
        $orderby            = $json->orderby;
        $ordering           = $json->ordering;
        $price_filter       = $json->price_filter;
        $minprice           = $json->minprice;
        $maxprice           = $json->maxprice;
    }


    $GLOBALS['epoxydreamshop'] = (object)[];

    if ( is_object( $defaults ) && !empty( $defaults ) ) {
        $GLOBALS['epoxydreamshop']->defaults = $defaults;
    }
        
    $GLOBALS['epoxydreamshop']->reload_counter = 0;
    $GLOBALS['epoxydreamshop']->screen_size = $screen_size;
    
    $GLOBALS['epoxydreamshop']->shop_args = (object)[];
    
    if( $screen_size === 'desktop' ) {
        $posts_per_page = 25;
    }    

    $GLOBALS['epoxydreamshop']->shop_args->posts_per_page = $posts_per_page;
    $GLOBALS['epoxydreamshop']->shop_args->onsale = $onsale;
    $GLOBALS['epoxydreamshop']->shop_args->layout = $layout;
    $GLOBALS['epoxydreamshop']->shop_args->orderby = $orderby;
    $GLOBALS['epoxydreamshop']->shop_args->ordering = $ordering;
    $GLOBALS['epoxydreamshop']->shop_args->price_filter = $price_filter;
    $GLOBALS['epoxydreamshop']->shop_args->minprice = $minprice;
    $GLOBALS['epoxydreamshop']->shop_args->maxprice = $maxprice;

}