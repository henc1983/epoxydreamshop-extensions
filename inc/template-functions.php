<?php


namespace EpoxyDreamShop\TemplateFunctions;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');



function ajax_searchbar() {
    $id = isset( $id ) ? $id : substr(md5(microtime()),rand(0,26),5);

    $unique_id = 'search-form-'.$id;

    $allowed_html = array(
        'svg' => array('fill' => array(),'stroke' => array(),'class' => array(),'style' => array(), 'viewBox' => array(), 'xmlns' => array() , 'stroke-width' => array()),
        'use' => array('xlink:href' => array(),'class' => array(),'style' => array()),
        'path' => array('stroke-linecap' => array(),'stroke-linejoin' => array(),'d' => array(), 'fill' => array())
    );


    ?>
    <form id="epoxydreamshop-<?php echo esc_attr( $unique_id )?>" role="search" aria-label="<?php esc_attr_e( 'Search Form', 'epoxydreamshop' )?>" class="ajax-searchbar" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <label for="<?php echo esc_attr( $unique_id )?>-input">
            <input autocomplete="off" type="search" id="<?php echo esc_attr( $unique_id ); ?>-input" class="search-field" placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'epoxydreamshop' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
        </label>
        <button type="submit" class="submit-button"><i class="far fa-search"></i></button>
    <div class="result-container"></div>
    </form>
    <?php
}




function product_categories( $args , $sub = false ) {
    
    $categories = get_terms( $args );

    if ( $sub == true ) {
        ?>
            <li class="category">
                <a class="category-card load-more" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
                    <i class="far fa-arrow-left-long"></i>
                    <h3 class="title"><?php echo esc_html( esc_html__( 'All products' , 'woocommerce' ) ); ?></h3>
                    <span class="count">(<?php 
                    $products = wc_get_products( array('paginate' => true, 'status' => 'publish') );
                    echo esc_html( $products->total );
                    ?>)</span>
                </a>
            </li>
        <?php
    }


    if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {


        foreach ( $categories as $category ) {
            $category_link = get_term_link( $category );
            $category_name = $category->name;
            $product_count = $category->count;
            
            if ( is_wp_error( $category_link ) ) {
                continue;
            }

            ?>
            <li class="category">
                <a class="category-card" href="<?php echo esc_url( $category_link ); ?>">
                    <h3 class="title"><?php echo esc_html( $category_name ); ?></h3>
                    <span class="count">(<?php echo esc_html( $product_count ); ?>)</span>
                </a>
            </li>
            <?php
        }
    }
}




function shop_layout_switch_form() {
    global $epoxydreamshop;

    if ( !is_object( $epoxydreamshop ) || empty( $epoxydreamshop ) || !property_exists( $epoxydreamshop , 'defaults' ) || !property_exists( $epoxydreamshop , 'shop_args' ) ) {
        return;
    }

    $layout = $epoxydreamshop->shop_args->layout;

    ?>
    <div id="epoxydreamshop-layout-form-wrapper">
        <form method="post" class="epoxydreamshop-layout-switch-form form">
            <div class="radio-section">
                <div class="radio-options">
                    <label for="epoxydreamshop-grid-layout-input-field" class="radio-btn <?php echo $layout == "grid" ? "checked" : "" ; ?>">
                        <input id="epoxydreamshop-grid-layout-input-field" type="radio" name="epoxydreamshop-layout" value="grid" <?php echo $layout == "grid" ? "checked" : "" ; ?> />
                        <i class="far fa-grid"></i>
                    </label>
                    <label for="epoxydreamshop-row-layout-input-field" class="radio-btn <?php echo $layout == "row" ? "checked" : "" ; ?>">
                        <input id="epoxydreamshop-row-layout-input-field" type="radio" name="epoxydreamshop-layout" value="row" <?php echo $layout == "row" ? "checked" : "" ; ?> />
                        <i class="far fa-bars"></i>
                    </label>
                </div>
            </div>
        </form>
    </div>
    <?php
}




function woocommerce_ordering( $layout , $catalog_option_checked = 'menu_order' ) {
    global $epoxydreamshop;

    if ( !is_object( $epoxydreamshop ) || empty( $epoxydreamshop ) || !property_exists( $epoxydreamshop , 'defaults' ) ) {
        return;
    }

    ?>
    <p class="epoxydreamshop-orderby-form form-wrapper">
        <form method="post" class="form" action="" id="woocommerce-ordering">
            <select name="epoxydreamshop-orderby" class="orderby">

                <?php foreach( $epoxydreamshop->defaults->ordering_options as $value => $title) : ?>
                    <option <?php echo ($catalog_option_checked == $value) ? "selected" : ""; ?> value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $title ); ?></option>
                <?php endforeach; ?>

            </select>
        </form>
    </p>
    <?php
}




function woocommerce_results_count() {
	if ( ! wc_get_loop_prop( 'is_paginated' ) || ! woocommerce_products_will_display() ) {
        return;
    }

    $default_orderby = apply_filters( 'woocommerce_default_catalog_orderby', get_option( 'woocommerce_default_catalog_orderby', '' ) );
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $orderby = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : $default_orderby;

    $orderby = 'menu_order' === $orderby ? '' : $orderby;

    $orderby = is_string( $orderby ) ? $orderby : '';

    $catalog_orderedby_options = apply_filters(
        'woocommerce_catalog_orderedby',
        array(
            'menu_order' => __( 'Default sorting', 'woocommerce' ),
            'popularity' => __( 'Sorted by popularity', 'woocommerce' ),
            'rating'     => __( 'Sorted by average rating', 'woocommerce' ),
            'date'       => __( 'Sorted by latest', 'woocommerce' ),
            'price'      => __( 'Sorted by price: low to high', 'woocommerce' ),
            'price-desc' => __( 'Sorted by price: high to low', 'woocommerce' ),
        )
    );
    $orderedby                 = isset( $catalog_orderedby_options[ $orderby ] ) ? $catalog_orderedby_options[ $orderby ] : '';
    $orderedby                 = is_string( $orderedby ) ? $orderedby : '';
    $args                      = array(
        'total'     => wc_get_loop_prop( 'total' ),
        'per_page'  => wc_get_loop_prop( 'per_page' ),
        'current'   => wc_get_loop_prop( 'current_page' ),
        'orderedby' => $orderedby,
    );

    wc_get_template( 'loop/result-count.php', $args );
}




function woocommerce_pagination( $class = '' ) {
	echo '<nav class="woocommerce-pagination '. $class .'">';

    echo paginate_links( array(
        'type'      => 'list',
        'prev_text' => '&larr;',
        'next_text' => '&rarr;',
    ) );

    echo '</nav>';
}




function empty_cart() {
	?>
    <div class="mini-cart-contents__empty-cart">
        <h3>Oops!</h3>
        <p>Úgy néz ki, hogy üres a kosarad.</p>
        <img class="empty-cart-image-attachment" src="<?php echo EPOXYDREAMSHOP_PLUGIN_URI . '/assets/images/empty-cart.png' ?>" alt="Empty Cart">
    </div>
    <?php
}