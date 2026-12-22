<?php


// define main namespace
namespace EpoxyDreamShop\Fragments;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');




add_filter('add_to_cart_fragments', '\EpoxyDreamShop\Fragments\header_cart_button_badge');
add_filter('add_to_cart_fragments', '\EpoxyDreamShop\Fragments\mini_cart_contents');




function header_cart_button_badge( $fragments ) {
    global $woocommerce;

    $fragments['span.badge-counter-cart'] = '<span class="badge-counter-cart">' . WC()->cart->get_cart_contents_count() . '</span>';
    $fragments['span.badge-counter-cart.text-white'] = '<span class="badge-counter-cart.text-white">' . WC()->cart->get_cart_contents_count() . '</span>';
    $fragments['h4.mini-cart-contents__total-price'] = '<h4 class="mini-cart-contents__total-price">' . \EpoxyDreamShop\Functions\get_cart_total() . '</h4>';

    return $fragments;

}




function mini_cart_contents( $fragments ) {
    global $woocommerce;

    ob_start();

    $html = ob_get_contents();

    $fragments['div#mini-cart-contents.mini-cart-contents'] = '<span class="badge-counter-cart"">' . WC()->cart->get_cart_contents_count() . '</span>';

    return $fragments;

}