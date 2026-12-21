<?php


// define main namespace
namespace EpoxyDreamShop\Functions;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');



function page_reload() {
    print('<script type="text/javascript">window.top.location="'.$_SERVER['REQUEST_URI'].'";</script>');
    exit;
}




// Drop all trash from html code - good compress for inline js or css codes
function compress_html( $code ) {
    $search = [

    // Remove whitespaces after tags
    '/\>[^\S ]+/s',
    
    // Remove whitespaces before tags
    '/[^\S ]+\</s',
    
    // Remove multiple whitespace sequences
    '/(\s)+/s',
    
    // Removes comments
    '/<!--(.|\s)*?-->/'

    ];
    $replace = array('>', '<', '\\1');
    $code = preg_replace( $search, $replace, $code );
    return $code;
}




function is_mobile() {
    global $epoxydreamshop;

    $mobile = false;
    
    if ( is_object( $epoxydreamshop ) && property_exists( $epoxydreamshop , 'screen_size' ) ) {
        $mobile = $epoxydreamshop->screen_size === 'mobile' ? true : false;
    }

    return $mobile;
}


function get_cart_ids() {
    // Prevent errors in the Oxygen editor or when WooCommerce isn't loaded
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return array( 0 ); // Return 0 so WP_Query returns empty instead of all posts
    }

    $product_ids = array();

    foreach ( WC()->cart->get_cart() as $cart_item ) {
        // Use variation_id if it's a variable product, otherwise product_id
        $product_ids[] = $cart_item['variation_id'] ? $cart_item['variation_id'] : $cart_item['product_id'];
    }

    // WP_Query 'post__in' returns ALL posts if given an empty array, so fallback to array(0)
    return ! empty( $product_ids ) ? $product_ids : array( 0 );
}





function get_cart_quantity( $target_product_id = 0 ) {
    // Fallback to the current post ID if none is passed (useful inside loops)
    if ( ! $target_product_id ) {
        $target_product_id = get_the_ID();
    }

    // Safely exit if WooCommerce cart isn't initialized (e.g., inside the Oxygen editor)
    if ( ! function_exists( 'WC' ) || ! WC()->cart || ! $target_product_id ) {
        return 0;
    }

    $total_quantity = 0;

    foreach ( WC()->cart->get_cart() as $cart_item ) {
        // Check both the parent product_id and variation_id
        if ( $cart_item['product_id'] == $target_product_id || $cart_item['variation_id'] == $target_product_id ) {
            $total_quantity += $cart_item['quantity'];
        }
    }

    return $total_quantity;
}




function get_cart_total() {
    // Safely return formatted 0 if WooCommerce cart isn't loaded (e.g., in the Oxygen editor)
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return function_exists( 'wc_price' ) ? wc_price( 0 ) : '0';
    }

    // Returns the formatted cart total (includes currency symbol, taxes, shipping, and discounts)
    return WC()->cart->get_total();
}