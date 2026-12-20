<?php




function epoxydream_ajax_search_handler() {
    if ( ! wp_verify_nonce( $_POST['nonce'], 'epoxydreamshop' ) ) {
		die ( 'Busted!');
    }

    // Biztonsági ellenőrzés: van-e beérkező kulcsszó
    if ( ! isset( $_POST['keyword'] ) || empty( $_POST['keyword'] ) ) {
        wp_send_json_error( 'Nincs kulcsszó megadva.' );
    }

    $keyword = sanitize_text_field( $_POST['keyword'] );

    // WordPress lekérdezés beállítása (itt most termékekre vagy posztokra keresünk)
    $args = array(
        'post_type'      => 'product', // Csak termékek között keresünk
        'post_status'    => 'publish',
        'posts_per_page' => 5,         // Maximum 5 találat az élő listában
        's'              => $keyword,
        'meta_query'     => array(
            array(
                'key'     => '_stock_status',
                'value'   => 'instock', // Csak az "instock" (készleten) állapotúak
                'compare' => '='
            )
        )
    );

    $query = new WP_Query( $args );
    $output = '';

    if ( $query->have_posts() ) {
        $output .= '<ul class="search-results-list">';
        while ( $query->have_posts() ) {
            $query->the_post();
            
            $_product = wc_get_product( get_the_ID() );

            $output .= '<li class="search-list-item">';
            $output .= '<a class="search-product" href="' . esc_url( get_permalink() ) . '">';
            
            // Ha van kiemelt kép, megjelenítjük egy kis ikonként
            if ( has_post_thumbnail() ) {
                $output .= get_the_post_thumbnail( get_the_ID(), array( 100, 100 ) );
            }
            
            $output .= '<div class="search-body">';
            $output .= '<h2 class="search-title">' . get_the_title() . '</h2>';

            $output .= '<p class="search-price">' . $_product->get_price_html() . '</p>';
            $output .= '</div>';
            $output .= '</a>';
            $output .= '</li>';
        }
        $output .= '</ul>';
        $output .= '<button type="submit" class="search-submit">Mutasd az összeset<i class="far fa-arrow-right-long"></i></button>';
        
        wp_reset_postdata();
        
        // Sikeres válasz küldése a HTML tartalommal
        wp_send_json_success( $output );
    } else {
        wp_send_json_error( 'Nincs találat' );
    }

    wp_die(); // WordPress AJAX lezárás
}

// Regisztráljuk a funkciót bejelentkezett és vendég felhasználóknak is
add_action( 'wp_ajax_epoxydream_ajax_search', 'epoxydream_ajax_search_handler' );
add_action( 'wp_ajax_nopriv_epoxydream_ajax_search', 'epoxydream_ajax_search_handler' );
