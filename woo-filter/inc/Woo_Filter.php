<?php 
if ( !defined( 'ABSPATH' ) ) {
    exit;
} // Exit if accessed directly

require_once 'Ajax/AjaxWooFilter.php';

class Woo_Filter{

    private static $_instance = null;

    public function __construct(){
        AjaxWooFilter::getInstance();
        add_action( 'wp_enqueue_scripts', [$this, 'woo_filter_enqueue_styles'], 20 );
    }
    public function woo_filter_enqueue_styles() {
        $the_theme = wp_get_theme();
        wp_enqueue_style( 'child-woo-filters-css', get_stylesheet_directory_uri() . '/woo_filter/css/woocommerce-filters.min.css', array(), $the_theme->get( 'Version' ) );
    }

    public static function getInstance() {
        if ( !isset( self::$_instance ) ) {
            self::$_instance = new Woo_Filter();
        }
        return self::$_instance;
    }
}
Woo_Filter::getInstance();
?>