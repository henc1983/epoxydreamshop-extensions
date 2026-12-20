<?php


// define main namespace
namespace EpoxyDreamShop\Admin\TemplateFunctions;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');




function admin_page_contents() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    
	$activetab = 'user';

	if ( isset( $_GET['tab'] ) && !empty( $_GET['tab'] ) ) {
		$activetab = $_GET['tab'];
	}

    $options = get_option( 'epoxydreamshop_options', array() );
    

    $tabs = [
		'user' => [ esc_html__( 'User' , 'epoxydreamshop' ) , '' ],
		'company' => [ esc_html__( 'Company' , 'epoxydreamshop' ) , '' ],
		'bank_informations' => [ esc_html__( 'Bank Information' , 'epoxydreamshop' ) , '' ],
		'accountant' => [ esc_html__( 'Accountant' , 'epoxydreamshop' ) , '' ],
		'settings' => [ esc_html__( 'Settings' , 'epoxydreamshop' ) , '' ],
	];
    
    ?>
    <div class="wrap">
        <h1>EpoxyDreamShop beállítások</h1>
        
        <?php settings_errors( 'epoxydreamshop_messages' ); ?>
        
        <h2 class="nav-tab-wrapper">
			<?php foreach( $tabs as $tab => $data ) : ?>
				<a href="?page=epoxydreamshop&tab=<?php echo $tab ?>" class="nav-tab <?php echo ($tab === $activetab) ? 'nav-tab-active' : '' ?>"><?php echo $data[0]; ?></a>
			<?php endforeach; ?>
		</h2>
        
        <form action="options.php" method="post">
			<?php

			settings_fields( "epoxydreamshop_{$activetab}_group" );
			do_settings_sections( "epoxydreamshop_{$activetab}_page" );

			submit_button( 'Adatok mentése' );
			
			?>
        </form>
    </div>
    <?php
}




function render_text_field( $args ) {
    $field_id = $args['label_for'];
    $value    = get_option( $field_id, '' );
    
    // E-mail mező esetén használhatunk 'email' típust is a jobb validációért
    $type = ( $field_id === 'user_email' ) ? 'email' : 'text';

    printf(
        '<input type="%1$s" id="%2$s" name="%2$s" value="%3$s" class="regular-text" />',
        esc_attr( $type ),
        esc_attr( $field_id ),
        esc_attr( $value )
    );
}




function section_callback() {
    echo '<p>' . esc_html__( 'Please enter the user details below:', 'epoxydreamshop' ) . '</p>';
}