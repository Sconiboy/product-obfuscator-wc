# WooCommerce Product Obfuscator - Quick Start Guide

## Installation (5 Minutes)

### Step 1: Upload Plugin

1. Download the plugin ZIP file
2. Go to **WordPress Admin > Plugins > Add New > Upload Plugin**
3. Choose the ZIP file and click **Install Now**
4. Click **Activate Plugin**

### Step 2: Basic Configuration

1. Go to **WooCommerce > Product Obfuscator**
2. Check **Enable Obfuscation**
3. Select an obfuscation method (start with "Random Generic Products")
4. Choose payment gateways to apply obfuscation to
5. Click **Save Settings**

### Step 3: Test

1. Place a test order on your store
2. Check your payment processor dashboard
3. Verify that product names are obfuscated
4. Check that customer sees real product names in order email

**That's it! Your store is now protected.**

---

## Common Use Cases

### Use Case 1: Replace Sensitive Product Names

**Scenario:** You sell products with names that payment processors might flag (e.g., THCa, Delta-8, etc.)

**Solution:**
1. Select **Word Replacement** method
2. Add rules:
   - "THCa" → "CBD"
   - "Delta-8" → "Hemp Extract"
3. Save settings

**Result:** Payment processor sees "CBD" and "Hemp Extract" instead of flagged terms.

---

### Use Case 2: Complete Product Anonymization

**Scenario:** You want payment processors to see only generic product names.

**Solution:**
1. Select **Random Generic Products** method
2. Customize the list of generic names (T-Shirt, Sweatshirt, etc.)
3. Select all payment gateways
4. Save settings

**Result:** All products appear as random generic items to payment processors.

---

### Use Case 3: Map to Safe Products (Pro)

**Scenario:** You want to replace sensitive products with actual safe products from your catalog.

**Solution:**
1. Select **Real Products from Store** method
2. Choose source: **By Category**
3. Select safe product categories (e.g., "Apparel", "Accessories")
4. Enable **Preserve Pricing** to keep original prices
5. Save settings

**Result:** Sensitive products are replaced with random safe products from selected categories.

---

### Use Case 4: Hide Site Information (Pro)

**Scenario:** You want payment processors to see a different business name and URL.

**Solution:**
1. Enable **Modify Site Info**
2. Enter **Custom Site Name**: "Generic Store LLC"
3. Enter **Custom Site URL**: "https://example.com"
4. Save settings

**Result:** Payment processor sees generic business information instead of your real site.

---

## Free vs Pro Decision Guide

### Choose Free If:
- You only need basic word replacement (1 rule)
- You use only 1 payment gateway
- You're on a tight budget
- You want to test the concept first

### Upgrade to Pro If:
- You need multiple word replacement rules
- You use multiple payment gateways
- You want to map to real products
- You need site information protection
- You want priority support

---

## Troubleshooting

### Problem: Obfuscation Not Working

**Check:**
1. Is plugin enabled? (WooCommerce > Product Obfuscator)
2. Is payment gateway selected?
3. Did you save settings?
4. Check WooCommerce logs (WooCommerce > Status > Logs)

### Problem: Customer Sees Obfuscated Names

**This should never happen!** If it does:
1. Deactivate plugin immediately
2. Check for conflicting plugins
3. Contact support with details

### Problem: Payment Gateway Errors

**Try:**
1. Disable obfuscation temporarily
2. Test payment gateway
3. Re-enable obfuscation
4. If errors persist, try different obfuscation method

---

## Best Practices

### 1. Test Before Going Live
- Place test orders
- Check payment processor dashboard
- Verify customer emails show real names
- Test with different payment methods

### 2. Keep Generic Names Realistic
- Use common product types
- Avoid suspicious names
- Match general price ranges

### 3. Monitor Payment Processor
- Check for any flags or warnings
- Review transaction details
- Adjust obfuscation if needed

### 4. Update Regularly
- Keep plugin updated
- Check for new features
- Review settings periodically

### 5. Document Your Setup
- Note which gateways use obfuscation
- Keep track of word replacement rules
- Document any custom configurations

---

## Support

### Free Version
- Check documentation first
- Search WordPress.org support forum
- Post in community forum

### Pro Version
- Email: support@yoursite.com
- Response time: 24 hours (business days)
- Include: WordPress version, WooCommerce version, error logs

---

## Next Steps

1. **Configure your preferred method** - Choose what works best for your store
2. **Test thoroughly** - Place multiple test orders
3. **Monitor results** - Check payment processor for 1-2 weeks
4. **Adjust as needed** - Fine-tune settings based on results
5. **Consider upgrading** - Unlock Pro features when ready

---

## Resources

- **Full Documentation**: See README.md
- **Selling Guide**: See SELLING-GUIDE.md (for developers)
- **Architecture**: See ARCHITECTURE.md (technical details)

---

**Need Help?** Contact support@yoursite.com

**Ready to Upgrade?** Visit https://yoursite.com/upgrade

