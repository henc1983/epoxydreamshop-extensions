<?php


// define main namespace
namespace EpoxyDreamShop\Snippets;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');




add_action( 'wp_body_open', '\EpoxyDreamShop\Snippets\screen_size' , -1 );




function screen_size() {
    if ( defined( 'SHOW_CT_BUILDER' ) 
		|| isset( $_GET['ct_builder'] ) 
		|| isset( $_GET['oxygen_iframe'] ) 
		|| isset( $_GET['oxygen'] ) 
		|| isset( $_GET['breakdance_iframe'] ) ) {
        return;
    }

    global $epoxydreamshop;

    $value = 'desktop';
    $check = 'default';
    
    if ( is_object( $epoxydreamshop ) && property_exists( $epoxydreamshop , 'screen_size' ) ) {
        $value = $epoxydreamshop->screen_size;
        $check = 'epoxydreamshop';
    }


    ob_start();

    ?>
		<form id="epoxydreamshop-mediaquery-form" method="post" action="<?php echo esc_url( $_SERVER['REQUEST_URI'] ) ?>">
			<input type="hidden" name="epoxydreamshop-screen-size" value="<?php esc_attr_e( $value )?>" data-object="<?php esc_attr_e( $check )?>">
		</form>
		<script id="epoxydreamshop-mediaquery-form-check-script">
			(function($){
				const $screenForm = $("form[id='epoxydreamshop-mediaquery-form']");
				
				if (!$screenForm.length) return;
				
				let screen = $(window).width() >= 1119 ? 'desktop' : 'mobile';
				let $formInput = $screenForm.find('input[type="hidden"]');
		
				if ($formInput.val() !== screen) {
					$formInput.val(screen);
					$screenForm.trigger('submit');
				}

				$( window ).on( 'load' , function(){
					$('#epoxydreamshop-mediaquery-form-check-script').remove();
				} );
			})(jQuery);
		</script>
    <?php

    $html = ob_get_contents();
    ob_end_clean();

    echo \EpoxyDreamShop\Functions\compress_html( $html );
}