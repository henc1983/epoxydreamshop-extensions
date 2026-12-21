<?php


// define main namespace
namespace EpoxyDreamShop\PreGetPosts;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');




add_action( 'pre_get_posts', '\EpoxyDreamShop\PreGetPosts\woocommerce_query_loop' , 999 );




function woocommerce_query_loop( $query ) {

    if ( is_admin() || ( !is_shop() && !is_product_category() && !is_product_tag() ) ) {
        return;
    }


    global $epoxydreamshop;


    if ( !is_object( $epoxydreamshop ) || empty( $epoxydreamshop ) || !property_exists( $epoxydreamshop , 'shop_args' ) || !property_exists( $epoxydreamshop , 'defaults' ) ) {
        die('Main object missing or damaged!');
    }
   
    $product_per_page = property_exists( $epoxydreamshop->shop_args , 'posts_per_page' ) ? $epoxydreamshop->shop_args->posts_per_page : $epoxydreamshop->defaults->shop_settings->posts_per_page;
    
    $layout = property_exists( $epoxydreamshop->shop_args , 'layout' ) ? $epoxydreamshop->shop_args->layout : $epoxydreamshop->defaults->shop_settings->layout;
    $orderby = property_exists( $epoxydreamshop->shop_args , 'orderby' ) ? $epoxydreamshop->shop_args->orderby : $epoxydreamshop->defaults->shop_settings->orderby;
    $ordering = property_exists( $epoxydreamshop->shop_args , 'ordering' ) ? $epoxydreamshop->shop_args->ordering : $epoxydreamshop->defaults->shop_settings->ordering;
    
    $onsale = property_exists( $epoxydreamshop->shop_args , 'onsale' ) ? $epoxydreamshop->shop_args->onsale : $epoxydreamshop->defaults->shop_settings->onsale;

    $price_filter = property_exists( $epoxydreamshop->shop_args , 'price_filter' ) ? $epoxydreamshop->shop_args->price_filter : $epoxydreamshop->defaults->shop_settings->price_filter;
    $min_price = property_exists( $epoxydreamshop->shop_args , 'minprice' ) ? $epoxydreamshop->shop_args->minprice : $epoxydreamshop->defaults->shop_settings->minprice;
    $max_price = property_exists( $epoxydreamshop->shop_args , 'maxprice' ) ? $epoxydreamshop->shop_args->maxprice : $epoxydreamshop->defaults->shop_settings->maxprice;

    if ( ! is_admin() && $query->is_main_query() && ( is_shop() || is_product_category() || is_product_tag() ) ) {
    }
    
    $meta_query = $query->get('meta_query');

    if ( ! is_array( $meta_query ) ) {
        $meta_query = [];
    }
        
    if ( $onsale ) {    
        $meta_query[] = [
            'relation' => 'OR',
            [
                'key'           => '_sale_price',
                'value'         => 0,
                'compare'       => '>',
                'type'          => 'numeric'
            ],
            [
                'key'           => '_min_variation_sale_price',
                'value'         => 0,
                'compare'       => '>',
                'type'          => 'numeric'
            ]
        ];
    }

    if ( $price_filter && !( $min_price == 0 ) && !( $min_price == 0 ) ) {
    
        if ( !( $min_price == 0 ) ) {
            
            $meta_query[] = array(
                'key'     => '_price',
                'value'   => 3000,
                // 'value'   => $min_price,
                'compare' => '>=',
                'type'    => 'NUMERIC',
            );

        }
        
        if ( !( $max_price == 0 ) ) {
            
            $meta_query[] = array(
                'key'     => '_price',
                'value'   => 6000,
                // 'value'   => $max_price,
                'compare' => '<=',
                'type'    => 'NUMERIC',
            );

        }


    }

    if ( $orderby == 'price' ) {
        $query->set( 'meta_key', '_price' );
        $orderby = 'meta_value_num';
    }

    if ( !($orderby == 'menu_order') ) {
        $query->set( 'order', $ordering );
    }

    $query->set( 'orderby', $orderby );

    $query->set( 'layout', $layout );
    $query->set( 'posts_per_page', $product_per_page );
    $query->set( 'meta_query', $meta_query );

}