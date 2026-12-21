<?php


// define main namespace
namespace EpoxyDreamShop\Shortcodes;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');





function get_data_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'key' => '',
    ), $atts, 'epoxydreamshop_data' );

    $data = '';

    if ( isset( $atts['key'] ) ) {
        $data = $atts['key'];
    }
        
    $options = get_option( "epoxydreamshop_$data" , '' );
    
    if ( !empty( $options ) ) {
        return esc_html( $options );
    }

    return '';
}

add_shortcode( 'epoxydreamshop_data', '\EpoxyDreamShop\Shortcodes\get_data_shortcode' );
