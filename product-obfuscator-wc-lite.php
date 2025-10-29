<?php
/**
 * Plugin Name: Product Obfuscator for WC Lite
 * Plugin URI: https://wordpress.org/plugins/product-obfuscator-wc-lite/
 * Description: Protect your privacy by obfuscating product names with random generic products before they reach payment processors. Free version with basic features.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yoursite.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: product-obfuscator-wc-lite
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 6.0
 * WC tested up to: 8.5
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'PRODUCT_OBFUSCATOR_WC_LITE_VERSION', '1.0.0' );
define( 'PRODUCT_OBFUSCATOR_WC_LITE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'PRODUCT_OBFUSCATOR_WC_LITE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'PRODUCT_OBFUSCATOR_WC_LITE_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Define if this is the Pro version
define( 'WC_OBFUSCATOR_PRO', false ); // Lite version

/**
 * Check if WooCommerce is active
 */
function product_obfuscator_wc_lite_check_woocommerce() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        add_action( 'admin_notices', 'product_obfuscator_wc_lite_woocommerce_missing_notice' );
        return false;
    }
    return true;
}

/**
 * Display admin notice if WooCommerce is not active
 */
function product_obfuscator_wc_lite_woocommerce_missing_notice() {
    ?>
    <div class="notice notice-error">
        <p><?php esc_html_e( 'Product Obfuscator for WC Lite requires WooCommerce to be installed and active.', 'product-obfuscator-wc-lite' ); ?></p>
    </div>
    <?php
}

/**
 * Initialize the plugin
 */
function product_obfuscator_wc_lite_init() {
    // Check if WooCommerce is active
    if ( ! product_obfuscator_wc_lite_check_woocommerce() ) {
        return;
    }

    // Load plugin files
    require_once PRODUCT_OBFUSCATOR_WC_LITE_PLUGIN_DIR . 'includes/class-obfuscator-lite-core.php';
    require_once PRODUCT_OBFUSCATOR_WC_LITE_PLUGIN_DIR . 'includes/class-obfuscator-lite-admin.php';

    // Initialize core functionality
    Product_Obfuscator_WC_Lite_Core::get_instance();
    
    // Initialize admin if in admin area
    if ( is_admin() ) {
        Product_Obfuscator_WC_Lite_Admin::get_instance();
    }
}
add_action( 'plugins_loaded', 'product_obfuscator_wc_lite_init' );

/**
 * Activation hook
 */
function product_obfuscator_wc_lite_activate() {
    // Set default options
    $defaults = array(
        'enabled' => 'no',
        'obfuscation_method' => 'random',
        'random_products' => "T-Shirt\nSweatshirt\nPants\nShoes\nHat",
    );
    
    add_option( 'product_obfuscator_wc_lite_settings', $defaults );
}
register_activation_hook( __FILE__, 'product_obfuscator_wc_lite_activate' );

/**
 * Deactivation hook
 */
function product_obfuscator_wc_lite_deactivate() {
    // Clean up if needed
}
register_deactivation_hook( __FILE__, 'product_obfuscator_wc_lite_deactivate' );

/**
 * Add settings link on plugin page
 */
function product_obfuscator_wc_lite_plugin_action_links( $links ) {
    $settings_link = '<a href="' . admin_url( 'admin.php?page=wc-obfuscator-lite' ) . '">' . esc_html__( 'Settings', 'product-obfuscator-wc-lite' ) . '</a>';
    $pro_link = '<a href="https://08f1671e-4162-41ca-a0af-e0c6fef0a50c.paylinks.godaddy.com/wp-obuscator" style="color:#46b450;font-weight:bold;">' . esc_html__( 'Upgrade to Pro', 'product-obfuscator-wc-lite' ) . '</a>';
    array_unshift( $links, $settings_link, $pro_link );
    return $links;
}
add_filter( 'plugin_action_links_' . PRODUCT_OBFUSCATOR_WC_LITE_PLUGIN_BASENAME, 'product_obfuscator_wc_lite_plugin_action_links' );

