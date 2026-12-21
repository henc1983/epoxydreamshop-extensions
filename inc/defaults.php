<?php


// define main namespace
namespace EpoxyDreamShop\Defaults;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');



function get_defaults() {
    return (object)[

        'ordering_options' => [
            'menu_order' => __( 'Default' , 'epoxydreamshop' ),
            'date-DESC' => __( 'New to old' , 'epoxydreamshop' ),
            'date-ASC' => __( 'Old to new' , 'epoxydreamshop' ),
            'title-ASC' => __( 'Sort by Title (A-Z)' , 'epoxydreamshop' ),
            'title-DESC' => __( 'Sort by Title (Z-A)' , 'epoxydreamshop' ),
            'price-ASC' => __( 'Price low to high' , 'epoxydreamshop' ),
            'price-DESC' => __( 'Price high to low' , 'epoxydreamshop' ),
        ],

        'screen_size'               => 'desktop',
        'ordering_option_values'          => [ 'ASC' , 'DESC' ],
        'layout_option_values'            => [ 'grid' , 'row' ],
        'orderby_option_values'           => [ 'menu_order' , 'date' , 'title' , 'price' ],
        

        'shop_settings'             => (object)[
            'posts_per_page'        => 24,
            'onsale'                => 0,
            'layout'                => 'grid',
            'orderby'               => 'menu_order',
            'ordering'              => 'DESC',
            'price_filter'          => 0,
            'minprice'              => 0,
            'maxprice'              => 0,
        ],

    ];
}
