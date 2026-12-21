<?php


// define main namespace
namespace EpoxyDreamShop\OxygenElements;




// Exit if try to access directly
defined('ABSPATH') or die('Hey! Are You human?!');




use function Breakdance\Util\getDirectoryPathRelativeToPluginFolder as getDirPath;
use function Breakdance\ElementStudio\registerSaveLocation;




add_action( 'breakdance_loaded', '\EpoxyDreamShop\OxygenElements\elements_registering', 9 );




function elements_registering() {
    
    registerSaveLocation(
        getDirPath( EPOXYDREAMSHOP_PLUGIN_DIR ) . '/oxygen/elements',
        'EpoxyDreamShop',
        'element',
        "EpoxyDreamShop",
        false
    );

    registerSaveLocation(
        getDirPath( EPOXYDREAMSHOP_PLUGIN_DIR ) . '/oxygen/macros',
        'EpoxyDreamShop',
        'macro',
        "EpoxyDreamShop",
        false
    );

    registerSaveLocation(
        getDirPath( EPOXYDREAMSHOP_PLUGIN_DIR ) . '/oxygen/presets',
        'EpoxyDreamShop',
        'preset',
        "EpoxyDreamShop",
        false
    );
}