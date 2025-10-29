<?php
/**
 * Core functionality for Product Obfuscator for WC Lite
 *
 * @package WC_Product_Obfuscator_Lite
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Product_Obfuscator_WC_Lite_Core {
    
    /**
     * Single instance of the class
     */
    private static $instance = null;
    
    /**
     * Plugin settings
     */
    private $settings;
    
    /**
     * Get instance
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->settings = get_option( 'product_obfuscator_wc_lite_settings', array() );
        
        // Only hook if enabled
        if ( isset( $this->settings['enabled'] ) && 'yes' === $this->settings['enabled'] ) {
            $this->init_hooks();
        }
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Hook into WooCommerce order processing
        add_filter( 'woocommerce_order_item_name', array( $this, 'obfuscate_product_name' ), 10, 3 );
        
        // Hook for payment gateway data
        add_filter( 'woocommerce_gateway_title', array( $this, 'maybe_obfuscate_gateway_data' ), 10, 2 );
    }
    
    /**
     * Obfuscate product name
     */
    public function obfuscate_product_name( $product_name, $item, $is_visible = true ) {
        // Only obfuscate during checkout/payment processing
        if ( ! $this->should_obfuscate() ) {
            return $product_name;
        }
        
        // Get random product name
        $obfuscated_name = $this->get_random_product_name();
        
        return $obfuscated_name ? $obfuscated_name : $product_name;
    }
    
    /**
     * Check if we should obfuscate
     */
    private function should_obfuscate() {
        // Only obfuscate during payment gateway processing
        // Not in admin, not in customer emails, not in order view
        if ( is_admin() || is_account_page() || is_wc_endpoint_url() ) {
            return false;
        }
        
        // Check if we're in payment gateway context
        if ( doing_action( 'woocommerce_api_request' ) || 
             doing_action( 'woocommerce_checkout_process' ) ||
             isset( $_GET['wc-api'] ) ) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Get random product name from settings
     */
    private function get_random_product_name() {
        $products_list = isset( $this->settings['random_products'] ) ? $this->settings['random_products'] : '';
        
        if ( empty( $products_list ) ) {
            // Default products if none set
            $products = array( 'T-Shirt', 'Sweatshirt', 'Pants', 'Shoes', 'Hat', 'Socks', 'Jacket', 'Shorts' );
        } else {
            // Split by newlines
            $products = array_filter( array_map( 'trim', explode( "\n", $products_list ) ) );
        }
        
        if ( empty( $products ) ) {
            return 'Product';
        }
        
        // Return random product
        return $products[ array_rand( $products ) ];
    }
    
    /**
     * Maybe obfuscate gateway data
     */
    public function maybe_obfuscate_gateway_data( $title, $gateway_id ) {
        if ( ! $this->should_obfuscate() ) {
            return $title;
        }
        
        return $title;
    }
}

