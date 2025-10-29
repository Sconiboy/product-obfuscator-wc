# WooCommerce Product Obfuscator - Plugin Architecture

## Overview

The **WooCommerce Product Obfuscator** is a privacy-focused plugin that modifies product information before it reaches payment processors. This allows store owners to protect sensitive product information while maintaining normal operations for customers and administrators.

## Core Functionality

### Primary Goal
Intercept order data after checkout but before payment gateway processing, modify product names and other sensitive information, then allow the payment to proceed with obfuscated data.

### Key Features

#### 1. Product Name Obfuscation Methods

**Option A: Random Generic Products**
- Predefined list of generic product names (T-Shirt, Sweatshirt, Pants, Hat, Socks, etc.)
- Randomly selects from list for each product in order
- Maintains price and quantity, only changes name

**Option B: Real Product Mapping**
- Map to actual products from the store
- Selection criteria:
  - By Category (select one or more categories)
  - By Tag (select one or more tags)
  - By Product Name (searchable dropdown)
  - By Product IDs (manual comma-separated list)
- Randomly selects from matching products
- Can preserve or randomize pricing

**Option C: Word Replacement**
- Search and replace specific words/phrases in product names
- Multiple replacement rules supported
- Example: "THCa" → "CBD", "Delta-8" → "Hemp Extract"
- Case-sensitive and case-insensitive options

#### 2. Payment Gateway Selection
- Choose which payment gateways trigger obfuscation
- Multi-select interface for all installed gateways
- Option to apply to "all gateways" or specific ones

#### 3. Site Information Modification
- Modify site name sent to payment processor
- Modify site URL sent to payment processor
- Modify order notes/descriptions
- Custom business name for payment processor

#### 4. Data Preservation
- Original order data preserved in order meta
- Admin and customer always see original product names
- Only payment processor sees obfuscated data
- Order emails show original data

## Technical Architecture

### File Structure
```
wc-product-obfuscator/
├── wc-product-obfuscator.php          (Main plugin file)
├── includes/
│   ├── class-obfuscator-core.php      (Core functionality)
│   ├── class-obfuscator-admin.php     (Admin settings)
│   ├── class-obfuscator-gateway.php   (Gateway integration)
│   └── class-obfuscator-helpers.php   (Helper functions)
├── admin/
│   ├── css/
│   │   └── admin-styles.css
│   ├── js/
│   │   └── admin-scripts.js
│   └── views/
│       └── settings-page.php
├── assets/
│   └── icon.png
└── README.md
```

### Hook Strategy

**Primary Hook: `woocommerce_checkout_order_processed`**
- Fires after order creation, before payment processing
- Receives `$order_id` parameter
- Perfect timing for data modification

**Alternative/Backup Hooks:**
- `woocommerce_checkout_create_order` - Earlier hook, before order save
- Gateway-specific hooks for individual gateways

**Filter Hooks for Site Info:**
- `bloginfo` - Modify site name
- `site_url` / `home_url` - Modify URLs
- Gateway-specific filters for payment data

### Data Flow

1. **Customer Checkout**
   - Customer sees real product names
   - Proceeds to payment

2. **Order Creation**
   - WooCommerce creates order with real data
   - Order stored in database with original information

3. **Pre-Payment Hook Fires**
   - Plugin intercepts at `woocommerce_checkout_order_processed`
   - Stores original data in order meta: `_original_product_data`
   - Modifies order items based on settings

4. **Payment Gateway Processing**
   - Gateway receives modified order data
   - Sends obfuscated information to payment processor
   - Payment processor sees generic/replacement products

5. **Post-Payment**
   - Order status updated
   - Original data remains in database
   - Admin sees original products
   - Customer sees original products in emails/account

6. **Optional: Data Restoration**
   - After payment complete, restore original names
   - Or keep modified for processor records only

### Database Schema

**Order Meta Keys:**
```php
_obfuscator_enabled          // Boolean: was obfuscation applied?
_obfuscator_method           // String: random|real_product|word_replace
_obfuscator_original_data    // Serialized array of original line item data
_obfuscator_gateway          // String: which gateway was used
_obfuscator_timestamp        // Timestamp of obfuscation
```

### Settings Structure

**Plugin Options (wp_options table):**
```php
wc_obfuscator_settings = array(
    'enabled' => true,
    'obfuscation_method' => 'random', // random|real_product|word_replace|mixed
    
    // Random method settings
    'random_products' => array('T-Shirt', 'Sweatshirt', 'Pants', 'Hat', 'Socks'),
    
    // Real product method settings
    'real_product_source' => 'category', // category|tag|name|ids
    'real_product_categories' => array(12, 15),
    'real_product_tags' => array(),
    'real_product_ids' => array(),
    'preserve_pricing' => false,
    
    // Word replacement settings
    'word_replacements' => array(
        array('search' => 'THCa', 'replace' => 'CBD', 'case_sensitive' => false),
        array('search' => 'Delta-8', 'replace' => 'Hemp Extract', 'case_sensitive' => false),
    ),
    
    // Gateway settings
    'enabled_gateways' => array('stripe', 'paypal'),
    'apply_to_all_gateways' => false,
    
    // Site info settings
    'modify_site_info' => true,
    'custom_site_name' => 'Generic Store',
    'custom_site_url' => 'https://example.com',
    'modify_order_notes' => true,
);
```

## Version Strategy

### Free Version (Lite)
**Features:**
- Single word replacement (1 rule only)
- Apply to 1 payment gateway
- Basic settings interface
- No support

**Limitations:**
- No random product selection
- No real product mapping
- No site info modification
- No priority support

### Premium Version (Pro)
**Features:**
- All obfuscation methods (random, real products, word replacement)
- Unlimited word replacement rules
- All payment gateways supported
- Site info modification
- Mixed obfuscation strategies
- Priority email support
- Automatic updates
- License key validation

**Pricing Ideas:**
- Single site: $49/year
- 5 sites: $99/year
- Unlimited: $199/year

## Security Considerations

1. **Data Integrity**: Original data always preserved
2. **Admin Access**: Only administrators can modify settings
3. **Nonce Verification**: All admin forms use WordPress nonces
4. **Sanitization**: All input sanitized and validated
5. **Escaping**: All output escaped for XSS prevention
6. **Capability Checks**: `manage_woocommerce` capability required

## Compatibility

**Requirements:**
- WordPress 5.8+
- WooCommerce 6.0+
- PHP 7.4+

**Tested With:**
- WordPress 6.4
- WooCommerce 8.5
- PHP 8.1

**Payment Gateway Compatibility:**
- Stripe
- PayPal (Standard, Express, Pro)
- Square
- Authorize.net
- Any WooCommerce-compatible gateway

## Future Enhancements

1. **Logging System**: Track all obfuscations for debugging
2. **Product Category Obfuscation**: Change product categories too
3. **Customer Data Obfuscation**: Modify customer names/addresses
4. **Conditional Rules**: Apply different obfuscation based on product, customer, or order total
5. **API Integration**: Allow external systems to trigger obfuscation
6. **Multi-language Support**: Translate obfuscated product names
7. **Analytics Dashboard**: Track obfuscation statistics

