<?php


// define main namespace
namespace EpoxyDreamShop\Admin;


// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');



add_action( 'admin_menu', '\EpoxyDreamShop\Admin\add_admin_menu' );
add_action( 'admin_init', '\EpoxyDreamShop\Admin\settings_api_init' );




function add_admin_menu() {
    add_menu_page(
        'EpoxyDreamShop',
        'EpoxyDreamShop',
        'manage_options',
        'epoxydreamshop',
        '\EpoxyDreamShop\Admin\TemplateFunctions\admin_page_contents',
        'dashicons-store',
        60
    );
}




function settings_api_init() {
    add_settings_section(
        'epoxydreamshop_user_section',					// Szekció ID
        esc_html__( 'User Information', 'epoxydreamshop' ), // Szekció címe
        '\EpoxyDreamShop\Admin\TemplateFunctions\section_callback',			// Szekció leírás callback
        'epoxydreamshop_user_page'					// Oldal slug (ahol megjelenik)
    );

    add_settings_section(
        'epoxydreamshop_bank_informations_section',					// Szekció ID
        esc_html__( 'Bank Information', 'epoxydreamshop' ), // Szekció címe
        '\EpoxyDreamShop\Admin\TemplateFunctions\section_callback',			// Szekció leírás callback
        'epoxydreamshop_bank_informations_page'					// Oldal slug (ahol megjelenik)
    );

    add_settings_section(
        'epoxydreamshop_accountant_section',					// Szekció ID
        esc_html__( 'Accountant of your Company', 'epoxydreamshop' ), // Szekció címe
        '\EpoxyDreamShop\Admin\TemplateFunctions\section_callback',			// Szekció leírás callback
        'epoxydreamshop_accountant_page'					// Oldal slug (ahol megjelenik)
    );

    add_settings_section(
        'epoxydreamshop_company_section',					// Szekció ID
        esc_html__( 'Company', 'epoxydreamshop' ), // Szekció címe
        '\EpoxyDreamShop\Admin\TemplateFunctions\section_callback',			// Szekció leírás callback
        'epoxydreamshop_company_page'					// Oldal slug (ahol megjelenik)
    );

    add_settings_section(
        'epoxydreamshop_settings_section',					// Szekció ID
        esc_html__( 'Settings', 'epoxydreamshop' ), // Szekció címe
        '\EpoxyDreamShop\Admin\TemplateFunctions\section_callback',			// Szekció leírás callback
        'epoxydreamshop_settings_page'					// Oldal slug (ahol megjelenik)
    );


    $user_fields = array(
        'epoxydreamshop_user_name' => [ esc_html__( 'Name' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_user_phone' => [ esc_html__( 'Phone' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_user_email' => [ esc_html__( 'Email' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_user_address' => [ esc_html__( 'Address' , 'epoxydreamshop' ) ] ,
    );


    $accountant_fields = array(
        'epoxydreamshop_accountant_name' => [ esc_html__( 'Name' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_accountant_phone' => [ esc_html__( 'Phone' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_accountant_email' => [ esc_html__( 'Email' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_accountant_address' => [ esc_html__( 'Address' , 'epoxydreamshop' ) ] ,
    );

    $bank_fields = array(
        'epoxydreamshop_bank_name' => [ esc_html__( 'Name of Bank' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_bank_phone' => [ esc_html__( 'Phone' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_bank_email' => [ esc_html__( 'Email' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_bank_address' => [ esc_html__( 'Address' , 'epoxydreamshop' ) ] ,
        'epoxydreamshop_bank_hanging_time' => [ esc_html__( 'Hanging time' , 'epoxydreamshop' ) ] ,
        'epoxydreamshop_bank_beneficiary' => [ esc_html__( 'Beneficiary' , 'epoxydreamshop' ) ] ,
        'epoxydreamshop_bank_account' => [ esc_html__( 'Account number' , 'epoxydreamshop' ) ] ,
        'epoxydreamshop_bank_comment' => [ esc_html__( 'Comment section' , 'epoxydreamshop' ) ] ,
        'epoxydreamshop_bank_swift' => [ esc_html__( 'SWIFT' , 'epoxydreamshop' ) ] ,
    );

    $company_fields = array(
        'epoxydreamshop_company_name' => [ esc_html__( 'Name' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_company_facebook' => [ esc_html__( 'Facebook' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_company_tiktok' => [ esc_html__( 'Tiktok' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_company_email' => [ esc_html__( 'Email' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_company_phone' => [ esc_html__( 'Phone' , 'epoxydreamshop' ) ] , 
        'epoxydreamshop_company_register_number' => [ esc_html__( 'Register number' , 'epoxydreamshop' ) ] ,
        'epoxydreamshop_company_tax_number' => [ esc_html__( 'Tax number' , 'epoxydreamshop' ) ] ,
        'epoxydreamshop_company_headquarters' => [ esc_html__( 'Headquarters' , 'epoxydreamshop' ) ] ,
        'epoxydreamshop_company_location' => [ esc_html__( 'Location' , 'epoxydreamshop' ) ] ,
        'epoxydreamshop_company_activity_scope' => [ esc_html__( 'Activity scope' , 'epoxydreamshop' ) ] ,
        'epoxydreamshop_company_hanging_time' => [ esc_html__( 'Hanging Time' , 'epoxydreamshop' ) ] ,
    );

    $settings_fields = array(
        'epoxydreamshop_setting_facebook' => [ esc_html__( 'Facebook' , 'epoxydreamshop' ) ] , 
    );


    foreach ( $user_fields as $field_id => $field ) {
        
        // Beállítás regisztrálása az adatbázisban (opcionális sanitization-nel)
        register_setting(
            'epoxydreamshop_user_group', // Opciócsoport neve
            $field_id,                       // Opció neve az adatbázisban
            array(
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'default'           => '',
            )
        );

        // Mező hozzáadása a felülethez
        add_settings_field(
            $field_id,                             // Mező ID
            $field[0],                          // Mező címkéje (Lokalizált)
            '\EpoxyDreamShop\Admin\TemplateFunctions\render_text_field',    // Közös renderelő callback függvény
            'epoxydreamshop_user_page',        // Oldal slug
            'epoxydreamshop_user_section',         // Szekció ID, ahová tartozik
            array( 'label_for' => $field_id )      // Extra paraméterek (áthozza az ID-t a callbacknek)
        );
    }
    
    
    foreach ( $bank_fields as $field_id => $field ) {
        
        // Beállítás regisztrálása az adatbázisban (opcionális sanitization-nel)
        register_setting(
            'epoxydreamshop_bank_informations_group', // Opciócsoport neve
            $field_id,                       // Opció neve az adatbázisban
            array(
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'default'           => '',
            )
        );

        // Mező hozzáadása a felülethez
        add_settings_field(
            $field_id,                             // Mező ID
            $field[0],                          // Mező címkéje (Lokalizált)
            '\EpoxyDreamShop\Admin\TemplateFunctions\render_text_field',    // Közös renderelő callback függvény
            'epoxydreamshop_bank_informations_page',        // Oldal slug
            'epoxydreamshop_bank_informations_section',         // Szekció ID, ahová tartozik
            array( 'label_for' => $field_id )      // Extra paraméterek (áthozza az ID-t a callbacknek)
        );
    }
    
    
    foreach ( $accountant_fields as $field_id => $field ) {
        
        // Beállítás regisztrálása az adatbázisban (opcionális sanitization-nel)
        register_setting(
            'epoxydreamshop_accountant_group', // Opciócsoport neve
            $field_id,                       // Opció neve az adatbázisban
            array(
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'default'           => '',
            )
        );

        // Mező hozzáadása a felülethez
        add_settings_field(
            $field_id,                             // Mező ID
            $field[0],                          // Mező címkéje (Lokalizált)
            '\EpoxyDreamShop\Admin\TemplateFunctions\render_text_field',    // Közös renderelő callback függvény
            'epoxydreamshop_accountant_page',        // Oldal slug
            'epoxydreamshop_accountant_section',         // Szekció ID, ahová tartozik
            array( 'label_for' => $field_id )      // Extra paraméterek (áthozza az ID-t a callbacknek)
        );
    }
    
    
    foreach ( $company_fields as $field_id => $field ) {
        
        // Beállítás regisztrálása az adatbázisban (opcionális sanitization-nel)
        register_setting(
            'epoxydreamshop_company_group', // Opciócsoport neve
            $field_id,                       // Opció neve az adatbázisban
            array(
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'default'           => '',
            )
        );

        // Mező hozzáadása a felülethez
        add_settings_field(
            $field_id,                             // Mező ID
            $field[0],                          // Mező címkéje (Lokalizált)
            '\EpoxyDreamShop\Admin\TemplateFunctions\render_text_field',    // Közös renderelő callback függvény
            'epoxydreamshop_company_page',        // Oldal slug
            'epoxydreamshop_company_section',         // Szekció ID, ahová tartozik
            array( 'label_for' => $field_id )      // Extra paraméterek (áthozza az ID-t a callbacknek)
        );
    }
    
    
    foreach ( $settings_fields as $field_id => $field ) {
        
        // Beállítás regisztrálása az adatbázisban (opcionális sanitization-nel)
        register_setting(
            'epoxydreamshop_settings_group', // Opciócsoport neve
            $field_id,                       // Opció neve az adatbázisban
            array(
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'default'           => '',
            )
        );

        // Mező hozzáadása a felülethez
        add_settings_field(
            $field_id,                             // Mező ID
            $field[0],                          // Mező címkéje (Lokalizált)
            '\EpoxyDreamShop\Admin\TemplateFunctions\render_text_field',    // Közös renderelő callback függvény
            'epoxydreamshop_settings_page',        // Oldal slug
            'epoxydreamshop_settings_section',         // Szekció ID, ahová tartozik
            array( 'label_for' => $field_id )      // Extra paraméterek (áthozza az ID-t a callbacknek)
        );
    }


}