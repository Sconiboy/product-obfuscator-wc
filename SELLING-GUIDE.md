# WooCommerce Product Obfuscator - Selling & Distribution Guide

## Overview

This guide will walk you through how to distribute, sell, and manage both the free and premium versions of the WooCommerce Product Obfuscator plugin.

## Table of Contents

1. [Creating Free vs Pro Versions](#creating-free-vs-pro-versions)
2. [WordPress.org Distribution (Free)](#wordpressorg-distribution-free)
3. [Selling the Pro Version](#selling-the-pro-version)
4. [License Management](#license-management)
5. [Auto-Update System](#auto-update-system)
6. [Marketing Strategy](#marketing-strategy)
7. [Support & Maintenance](#support--maintenance)

---

## Creating Free vs Pro Versions

### Free Version (Lite)

To create the free version, modify the main plugin file:

**File: `wc-product-obfuscator.php`**

```php
// Change this line:
define( 'WC_OBFUSCATOR_PRO', false ); // Set to false for Lite version

// Update plugin header:
/**
 * Plugin Name: WooCommerce Product Obfuscator Lite
 * Description: Protect your privacy with basic product obfuscation (Free version)
 */
```

**Features Included in Free:**
- Random generic products (1 method)
- Word replacement (1 rule only)
- 1 payment gateway
- Basic settings interface

**Features Locked (Pro Only):**
- Real product mapping
- Unlimited word replacement rules
- All payment gateways
- Site info modification
- Mixed strategies
- Priority support

### Pro Version

Keep the default settings:

```php
define( 'WC_OBFUSCATOR_PRO', true );
```

---

## WordPress.org Distribution (Free)

### Step 1: Prepare Plugin for WordPress.org

1. **Create `readme.txt` file** (WordPress.org format):

```txt
=== WooCommerce Product Obfuscator Lite ===
Contributors: yourusername
Tags: woocommerce, privacy, payment, obfuscation, security
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Protect your privacy by obfuscating product information before it reaches payment processors.

== Description ==

WooCommerce Product Obfuscator Lite helps protect sensitive product information by modifying product names before they're sent to payment processors.

**Free Features:**
* Random generic product names
* Basic word replacement (1 rule)
* Works with 1 payment gateway
* Customer transparency

**Pro Features:**
* Real product mapping (category, tag, ID)
* Unlimited word replacements
* All payment gateways
* Site info modification
* Mixed strategies
* Priority support

[Upgrade to Pro](https://yoursite.com/upgrade)

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/wc-product-obfuscator-lite/`
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Go to WooCommerce > Product Obfuscator to configure

== Frequently Asked Questions ==

= Will customers see obfuscated names? =
No, customers always see real product names.

= Does this work with all payment gateways? =
The free version supports 1 gateway. Pro supports unlimited.

== Screenshots ==

1. Settings page
2. Obfuscation methods
3. Gateway selection

== Changelog ==

= 1.0.0 =
* Initial release

== Upgrade Notice ==

= 1.0.0 =
Initial release of WooCommerce Product Obfuscator Lite.
```

2. **Add Screenshots** (optional but recommended):
   - Place PNG files in `assets/` folder
   - Name them: `screenshot-1.png`, `screenshot-2.png`, etc.

3. **Create SVN Repository Account**:
   - Go to https://wordpress.org/plugins/developers/
   - Request a new plugin
   - Wait for approval (can take 1-2 weeks)

4. **Upload to WordPress.org SVN**:

```bash
# Checkout SVN repository
svn co https://plugins.svn.wordpress.org/wc-product-obfuscator-lite

# Add files to trunk
cd wc-product-obfuscator-lite
cp -r /path/to/plugin/* trunk/

# Add assets (screenshots, banner, icon)
cp /path/to/assets/* assets/

# Commit to SVN
svn add trunk/*
svn add assets/*
svn ci -m "Initial commit of version 1.0.0"

# Tag the release
svn cp trunk tags/1.0.0
svn ci -m "Tagging version 1.0.0"
```

---

## Selling the Pro Version

### Option 1: Sell on Your Own Website (Recommended)

**Advantages:**
- 100% of revenue
- Full control
- Build your brand
- Collect customer emails

**Setup:**

1. **Create a Sales Page** on your website
2. **Use WooCommerce** to sell the plugin
3. **Set up pricing tiers**:
   - Single Site: $49/year
   - 5 Sites: $99/year
   - Unlimited Sites: $199/year
   - Lifetime: $299 (one-time)

4. **Create Product in WooCommerce**:
   - Product Type: Simple or Variable (for multiple licenses)
   - Downloadable: Yes
   - Virtual: Yes

5. **Use License Manager Plugin**:
   - Install "License Manager for WooCommerce"
   - Configure license generation
   - Set activation limits per license type

### Option 2: Sell on Marketplaces

#### CodeCanyon (Envato Market)

**Advantages:**
- Large audience
- Established marketplace
- Built-in payment processing

**Disadvantages:**
- 37.5% commission (you keep 62.5%)
- Must follow their guidelines
- Less control

**How to Submit:**
1. Create Envato account
2. Prepare plugin per their guidelines
3. Submit for review
4. Wait for approval (1-2 weeks)

#### WooCommerce.com Marketplace

**Advantages:**
- Targeted WooCommerce audience
- Official marketplace
- Trust factor

**Disadvantages:**
- 30% commission
- Strict requirements
- Review process

**How to Submit:**
1. Apply as a WooCommerce developer
2. Submit plugin for review
3. Meet quality standards
4. Ongoing support required

### Option 3: Hybrid Approach

- Free version on WordPress.org
- Pro version on your website
- Also list on marketplaces for extra exposure

---

## License Management

### Using "License Manager for WooCommerce"

1. **Install Plugin**:
```bash
# Install from WordPress.org
wp plugin install license-manager-for-woocommerce --activate
```

2. **Configure License Settings**:
   - Go to WooCommerce > Settings > License Manager
   - Set license key format
   - Configure activation limits
   - Set expiration periods

3. **Add License to Product**:
   - Edit your Pro plugin product
   - Check "Licensed product"
   - Set activation limit (1, 5, unlimited)
   - Set expiration (365 days for annual)

4. **Integrate License Check in Plugin**:

**File: `includes/class-obfuscator-license.php`** (create new file)

```php
<?php
class WC_Obfuscator_License {
    
    private $api_url = 'https://yoursite.com';
    private $license_key;
    
    public function __construct() {
        $this->license_key = get_option( 'wc_obfuscator_license_key' );
        add_action( 'admin_init', array( $this, 'check_license' ) );
    }
    
    public function activate_license( $license_key ) {
        $api_params = array(
            'action' => 'activate_license',
            'license' => $license_key,
            'item_name' => 'WooCommerce Product Obfuscator Pro',
            'url' => home_url()
        );
        
        $response = wp_remote_post( $this->api_url, array(
            'body' => $api_params,
            'timeout' => 15
        ) );
        
        if ( is_wp_error( $response ) ) {
            return false;
        }
        
        $license_data = json_decode( wp_remote_retrieve_body( $response ) );
        
        if ( $license_data->license === 'valid' ) {
            update_option( 'wc_obfuscator_license_key', $license_key );
            update_option( 'wc_obfuscator_license_status', 'valid' );
            return true;
        }
        
        return false;
    }
    
    public function check_license() {
        if ( empty( $this->license_key ) ) {
            return;
        }
        
        // Check license every 7 days
        $last_check = get_option( 'wc_obfuscator_license_last_check' );
        if ( $last_check && ( time() - $last_check ) < ( 7 * DAY_IN_SECONDS ) ) {
            return;
        }
        
        $api_params = array(
            'action' => 'check_license',
            'license' => $this->license_key,
            'url' => home_url()
        );
        
        $response = wp_remote_post( $this->api_url, array(
            'body' => $api_params,
            'timeout' => 15
        ) );
        
        if ( ! is_wp_error( $response ) ) {
            $license_data = json_decode( wp_remote_retrieve_body( $response ) );
            update_option( 'wc_obfuscator_license_status', $license_data->license );
            update_option( 'wc_obfuscator_license_last_check', time() );
        }
    }
    
    public function is_valid() {
        return get_option( 'wc_obfuscator_license_status' ) === 'valid';
    }
}
```

---

## Auto-Update System

### Method 1: Using Plugin Update Checker Library

1. **Download Library**:
```bash
cd /path/to/plugin
wget https://github.com/YahnisElsts/plugin-update-checker/archive/refs/heads/master.zip
unzip master.zip
mv plugin-update-checker-master/plugin-update-checker.php includes/
```

2. **Add to Main Plugin File**:

```php
// In wc-product-obfuscator.php
require_once WC_OBFUSCATOR_PLUGIN_DIR . 'includes/plugin-update-checker.php';

$updateChecker = Puc_v4_Factory::buildUpdateChecker(
    'https://yoursite.com/wp-content/uploads/plugin-updates/wc-product-obfuscator.json',
    __FILE__,
    'wc-product-obfuscator'
);

// Optional: Add license key to update requests
$updateChecker->addQueryArgFilter(function($queryArgs) {
    $license_key = get_option('wc_obfuscator_license_key');
    if (!empty($license_key)) {
        $queryArgs['license_key'] = $license_key;
    }
    return $queryArgs;
});
```

3. **Create Update JSON File** on your server:

**File: `https://yoursite.com/wp-content/uploads/plugin-updates/wc-product-obfuscator.json`**

```json
{
    "name": "WooCommerce Product Obfuscator Pro",
    "slug": "wc-product-obfuscator",
    "version": "1.1.0",
    "download_url": "https://yoursite.com/downloads/wc-product-obfuscator-pro-1.1.0.zip",
    "requires": "5.8",
    "tested": "6.4",
    "requires_php": "7.4",
    "last_updated": "2025-01-15 12:00:00",
    "sections": {
        "description": "Bug fixes and improvements",
        "changelog": "<h4>1.1.0</h4><ul><li>Fixed: Issue with gateway detection</li><li>Added: New obfuscation method</li></ul>"
    }
}
```

4. **Protect Download URL**:

```php
// In your theme's functions.php or custom plugin
add_action('init', function() {
    if (isset($_GET['download_plugin']) && $_GET['download_plugin'] === 'wc-product-obfuscator') {
        $license_key = isset($_GET['license_key']) ? sanitize_text_field($_GET['license_key']) : '';
        
        // Verify license
        if (verify_license($license_key)) {
            $file = '/path/to/wc-product-obfuscator-pro-1.1.0.zip';
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="wc-product-obfuscator-pro.zip"');
            readfile($file);
            exit;
        } else {
            wp_die('Invalid license key');
        }
    }
});
```

### Method 2: Using Freemius SDK

Freemius provides a complete solution for licensing, updates, and payments.

1. **Sign up at Freemius.com**
2. **Add your plugin**
3. **Download SDK**
4. **Integrate into plugin**

---

## Marketing Strategy

### 1. WordPress.org Presence

- Submit free version
- Encourage reviews
- Respond to support threads
- Regular updates

### 2. Content Marketing

**Blog Posts:**
- "How to Protect Privacy with WooCommerce"
- "Payment Processor Monitoring: What You Need to Know"
- "5 Ways to Secure Your WooCommerce Store"

**Video Tutorials:**
- Installation guide
- Configuration walkthrough
- Use case demonstrations

### 3. Social Media

- Share on WordPress/WooCommerce Facebook groups
- Tweet about privacy concerns
- LinkedIn articles for B2B

### 4. Affiliate Program

- Offer 30% commission
- Provide marketing materials
- Track with WooCommerce Affiliates plugin

### 5. Email Marketing

- Collect emails from free users
- Send upgrade offers
- Share tips and use cases
- Announce new features

### 6. Partnerships

- Reach out to WooCommerce agencies
- Offer bulk licensing
- Create reseller program

---

## Support & Maintenance

### Free Version Support

- WordPress.org support forum only
- Community-driven
- Best effort response

### Pro Version Support

- Dedicated email support
- 24-hour response time (business days)
- Priority bug fixes
- Feature requests consideration

### Support Ticket System

Use a plugin like:
- Awesome Support
- WP Support Plus
- Help Scout (external)

### Documentation

- Comprehensive README
- Video tutorials
- FAQ section
- Knowledge base

### Updates

- Security patches: Immediate
- Bug fixes: Within 1 week
- New features: Quarterly
- Compatibility updates: As needed

---

## Pricing Strategy

### Suggested Pricing

| License Type | Price | Renewals |
|-------------|-------|----------|
| Single Site | $49/year | $29/year |
| 5 Sites | $99/year | $59/year |
| Unlimited | $199/year | $119/year |
| Lifetime (Single) | $299 | N/A |
| Lifetime (Unlimited) | $599 | N/A |

### Discounts

- Launch discount: 30% off (first month)
- Upgrade from free: 20% off
- Annual renewal: 40% off regular price
- Black Friday/Cyber Monday: 50% off

---

## Legal Considerations

### Terms of Service

Include:
- License grant
- Restrictions
- Refund policy (30 days)
- Support terms
- Updates policy

### Privacy Policy

State:
- No data collected by plugin
- License verification process
- Update check process

### GPL Compliance

- Plugin must be GPL-licensed
- Can charge for distribution and support
- Cannot restrict redistribution
- Provide source code

---

## Next Steps

1. **Week 1-2**: Finalize plugin, create free version
2. **Week 3-4**: Submit to WordPress.org, wait for approval
3. **Week 5-6**: Build sales page, set up licensing
4. **Week 7-8**: Launch Pro version, marketing push
5. **Ongoing**: Support, updates, marketing

---

## Resources

- **WordPress.org Plugin Handbook**: https://developer.wordpress.org/plugins/
- **License Manager for WooCommerce**: https://wordpress.org/plugins/license-manager-for-woocommerce/
- **Plugin Update Checker**: https://github.com/YahnisElsts/plugin-update-checker
- **Freemius SDK**: https://freemius.com/
- **CodeCanyon**: https://codecanyon.net/

---

## Questions?

This guide covers the complete process of selling WordPress plugins. Follow each step carefully, and you'll have a successful plugin business!

Good luck! 🚀

