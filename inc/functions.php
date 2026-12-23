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




function render_custom_oxy_minicart() {
    ob_start();
    ?>
    <div class="custom-minicart-wrapper">
        <?php if ( ! WC()->cart->is_empty() ) : ?>
            <ul class="mc-items-list">
                <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
                    $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                    $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

                    if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 ) :
                        $product_name  = $_product->get_name();
                        $thumbnail     = $_product->get_image( 'thumbnail' );
                        $product_price = WC()->cart->get_product_price( $_product );
                        $remove_url    = wc_get_cart_remove_url( $cart_item_key );
                        ?>
                        <li class="mc-item">
                            <?php echo $thumbnail; ?>
                            <div class="mc-details">
                                <span class="mc-title"><?php echo esc_html( $product_name ); ?></span>
                                <span class="mc-qty"><?php echo $cart_item['quantity']; ?> &times; <?php echo $product_price; ?></span>
                            </div>
                            <a href="<?php echo esc_url( $remove_url ); ?>" class="remove remove_from_cart_button mc-remove" data-product_id="<?php echo esc_attr( $product_id ); ?>" data-cart_item_key="<?php echo esc_attr( $cart_item_key ); ?>"><i class="far fa-trash"></i></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>

            <div class="mc-footer">
                <div class="mc-actions">
                    <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="mc-btn bg-light-darker mini-cart-contents__go-to-cart-button mc-btn-cart">Irány a kosár oldal <i class="far fa-arrow-right-long"></i></a>
                </div>
            </div>
        <?php else : ?>
            <p class="mc-empty">A kosarad jelenleg üres.</p>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}




function empty_cart_html() {
    ob_start();
    
    ?>
    <div class="mini-cart-contents__empty-cart">
        <h3>Oops!</h3>
        <p>Úgy néz ki, hogy üres a kosarad.</p>
        <img class="empty-cart-image-attachment" src="<?php echo EPOXYDREAMSHOP_PLUGIN_URI . '/assets/images/empty-cart.png' ?>" alt="Empty Cart">
    </div>
    <?php
    return ob_end_clean();
}