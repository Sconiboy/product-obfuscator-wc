<?php
/**
 * Admin functionality for Product Obfuscator for WC Lite
 *
 * @package WC_Product_Obfuscator_Lite
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Product_Obfuscator_WC_Lite_Admin {
    
    /**
     * Single instance of the class
     */
    private static $instance = null;
    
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
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_submenu_page(
            'woocommerce',
            __( 'Product Obfuscator Lite', 'product-obfuscator-wc-lite' ),
            __( 'Product Obfuscator', 'product-obfuscator-wc-lite' ),
            'manage_woocommerce',
            'wc-obfuscator-lite',
            array( $this, 'render_settings_page' )
        );
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        register_setting( 'product_obfuscator_wc_lite_settings', 'product_obfuscator_wc_lite_settings', array( $this, 'sanitize_settings' ) );
    }
    
    /**
     * Sanitize settings
     */
    public function sanitize_settings( $input ) {
        $sanitized = array();
        
        $sanitized['enabled'] = isset( $input['enabled'] ) ? 'yes' : 'no';
        $sanitized['obfuscation_method'] = 'random'; // Lite only supports random
        $sanitized['random_products'] = isset( $input['random_products'] ) ? sanitize_textarea_field( $input['random_products'] ) : '';
        
        return $sanitized;
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets( $hook ) {
        if ( 'woocommerce_page_wc-obfuscator-lite' !== $hook ) {
            return;
        }
        
        wp_enqueue_style( 'wc-obfuscator-lite-admin', PRODUCT_OBFUSCATOR_WC_LITE_PLUGIN_URL . 'admin/css/admin-styles.css', array(), PRODUCT_OBFUSCATOR_WC_LITE_VERSION );
    }
    
    /**
     * Render settings page
     */
    public function render_settings_page() {
        $settings = get_option( 'product_obfuscator_wc_lite_settings', array() );
        ?>
        <div class="wrap wc-obfuscator-lite-wrap">
            <h1><?php esc_html_e( 'Product Obfuscator for WC Lite', 'product-obfuscator-wc-lite' ); ?></h1>
            
            <!-- Upgrade Banner -->
            <div class="wc-obfuscator-upgrade-banner">
                <h2>🚀 <?php esc_html_e( 'Upgrade to Pro for More Features!', 'product-obfuscator-wc-lite' ); ?></h2>
                <p><?php esc_html_e( 'Get access to powerful features:', 'product-obfuscator-wc-lite' ); ?></p>
                <ul>
                    <li>✅ <?php esc_html_e( 'Map to real products by category, tag, or name', 'product-obfuscator-wc-lite' ); ?></li>
                    <li>✅ <?php esc_html_e( 'Unlimited word/phrase replacement rules', 'product-obfuscator-wc-lite' ); ?></li>
                    <li>✅ <?php esc_html_e( 'Modify site name and URL for payment processors', 'product-obfuscator-wc-lite' ); ?></li>
                    <li>✅ <?php esc_html_e( 'Select specific payment gateways to obfuscate', 'product-obfuscator-wc-lite' ); ?></li>
                    <li>✅ <?php esc_html_e( 'Priority email support', 'product-obfuscator-wc-lite' ); ?></li>
                    <li>✅ <?php esc_html_e( 'Lifetime updates', 'product-obfuscator-wc-lite' ); ?></li>
                </ul>
                <a href="https://08f1671e-4162-41ca-a0af-e0c6fef0a50c.paylinks.godaddy.com/wp-obuscator" class="button button-primary button-hero" target="_blank">
                    <?php esc_html_e( 'Upgrade to Pro - Only $49/year', 'product-obfuscator-wc-lite' ); ?>
                </a>
            </div>
            
            <form method="post" action="options.php">
                <?php settings_fields( 'product_obfuscator_wc_lite_settings' ); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="enabled"><?php esc_html_e( 'Enable Obfuscation', 'product-obfuscator-wc-lite' ); ?></label>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox" name="product_obfuscator_wc_lite_settings[enabled]" id="enabled" value="yes" <?php checked( isset( $settings['enabled'] ) && 'yes' === $settings['enabled'] ); ?>>
                                <?php esc_html_e( 'Enable product name obfuscation', 'product-obfuscator-wc-lite' ); ?>
                            </label>
                            <p class="description"><?php esc_html_e( 'When enabled, product names will be replaced with random generic products before reaching payment processors.', 'product-obfuscator-wc-lite' ); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="random_products"><?php esc_html_e( 'Random Product Names', 'product-obfuscator-wc-lite' ); ?></label>
                        </th>
                        <td>
                            <textarea name="product_obfuscator_wc_lite_settings[random_products]" id="random_products" rows="8" class="large-text"><?php echo esc_textarea( isset( $settings['random_products'] ) ? $settings['random_products'] : "T-Shirt\nSweatshirt\nPants\nShoes\nHat" ); ?></textarea>
                            <p class="description"><?php esc_html_e( 'Enter one product name per line. A random name will be selected for each order.', 'product-obfuscator-wc-lite' ); ?></p>
                        </td>
                    </tr>
                </table>
                
                <!-- Pro Features (Locked) -->
                <h2><?php esc_html_e( 'Pro Features (Upgrade Required)', 'product-obfuscator-wc-lite' ); ?></h2>
                <table class="form-table wc-obfuscator-pro-features-locked">
                    <tr>
                        <th scope="row">
                            <label><?php esc_html_e( 'Real Product Mapping', 'product-obfuscator-wc-lite' ); ?> 🔒</label>
                        </th>
                        <td>
                            <p class="description"><?php esc_html_e( 'Map obfuscated names to real products from your store by category, tag, or product ID.', 'product-obfuscator-wc-lite' ); ?></p>
                            <a href="https://08f1671e-4162-41ca-a0af-e0c6fef0a50c.paylinks.godaddy.com/wp-obuscator" class="button" target="_blank"><?php esc_html_e( 'Unlock with Pro', 'product-obfuscator-wc-lite' ); ?></a>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label><?php esc_html_e( 'Word Replacement Rules', 'product-obfuscator-wc-lite' ); ?> 🔒</label>
                        </th>
                        <td>
                            <p class="description"><?php esc_html_e( 'Replace specific words or phrases (e.g., "THCa" → "CBD"). Unlimited rules in Pro!', 'product-obfuscator-wc-lite' ); ?></p>
                            <a href="https://08f1671e-4162-41ca-a0af-e0c6fef0a50c.paylinks.godaddy.com/wp-obuscator" class="button" target="_blank"><?php esc_html_e( 'Unlock with Pro', 'product-obfuscator-wc-lite' ); ?></a>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label><?php esc_html_e( 'Site Information Modification', 'product-obfuscator-wc-lite' ); ?> 🔒</label>
                        </th>
                        <td>
                            <p class="description"><?php esc_html_e( 'Change site name, URL, and other details sent to payment processors.', 'product-obfuscator-wc-lite' ); ?></p>
                            <a href="https://08f1671e-4162-41ca-a0af-e0c6fef0a50c.paylinks.godaddy.com/wp-obuscator" class="button" target="_blank"><?php esc_html_e( 'Unlock with Pro', 'product-obfuscator-wc-lite' ); ?></a>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label><?php esc_html_e( 'Gateway Selection', 'product-obfuscator-wc-lite' ); ?> 🔒</label>
                        </th>
                        <td>
                            <p class="description"><?php esc_html_e( 'Choose which payment gateways to apply obfuscation to.', 'product-obfuscator-wc-lite' ); ?></p>
                            <a href="https://08f1671e-4162-41ca-a0af-e0c6fef0a50c.paylinks.godaddy.com/wp-obuscator" class="button" target="_blank"><?php esc_html_e( 'Unlock with Pro', 'product-obfuscator-wc-lite' ); ?></a>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}

