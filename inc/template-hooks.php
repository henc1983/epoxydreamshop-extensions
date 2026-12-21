<?php




// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');




add_action( 'epoxydreamshop_ajax_searchbar', '\EpoxyDreamShop\TemplateFunctions\ajax_searchbar' );
add_action( 'epoxydreamshop_empty_cart_image', '\EpoxyDreamShop\TemplateFunctions\empty_cart_image' );

add_action( 'epoxydreamshop_categories', '\EpoxyDreamShop\TemplateFunctions\product_categories' , 10 , 2 );
add_action( 'epoxydreamshop_shop_layout_switch', '\EpoxyDreamShop\TemplateFunctions\shop_layout_switch_form' );
add_action( 'epoxydreamshop_ordering', '\EpoxyDreamShop\TemplateFunctions\woocommerce_ordering' );
add_action( 'epoxydreamshop_results_count', '\EpoxyDreamShop\TemplateFunctions\woocommerce_results_count' );
add_action( 'epoxydreamshop_pagination', '\EpoxyDreamShop\TemplateFunctions\woocommerce_pagination' );