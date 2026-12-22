<?php


// define main namespace
namespace EpoxyDreamShop\Fragments;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');




add_filter('add_to_cart_fragments', '\EpoxyDreamShop\Fragments\header_cart_button_badge');
add_filter('add_to_cart_fragments', '\EpoxyDreamShop\Fragments\mini_cart_contents');




function header_cart_button_badge( $fragments ) {
    global $woocommerce;

    $fragments['span#header-cart-badge'] = '<span id="header-cart-badge" class="badge-counter-cart">' . WC()->cart->get_cart_contents_count() . '</span>';
    $fragments['span#mobile-cart-badge'] = '<span id="mobile-cart-badge" class="badge-counter-cart text-white">' . WC()->cart->get_cart_contents_count() . '</span>';
    $fragments['h4.mini-cart-contents__total-price'] = '<h4 class="mini-cart-contents__total-price">' . \EpoxyDreamShop\Functions\get_cart_total() . '</h4>';

    return $fragments;

}




function mini_cart_contents( $fragments ) {
    global $woocommerce;
   
    $fragments['div#mini-cart-loop'] = '<div id="mini-cart-loop" class="mini-cart-contents__products-list">' . \EpoxyDreamShop\Functions\render_custom_oxy_minicart() . '</div>';

    return $fragments;
}