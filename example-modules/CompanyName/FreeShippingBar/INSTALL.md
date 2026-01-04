# Quick Installation Guide

## Prerequisites

- Magento 2.4.4+
- PHP 8.1+
- **Hyvä Theme installed and active**
- Composer

## Step-by-Step Installation

### 1. Copy Module Files

```bash
# Navigate to your Magento root
cd /path/to/magento2

# Create directory structure
mkdir -p app/code/CompanyName/FreeShippingBar

# Copy module files
cp -r /path/to/CompanyName/FreeShippingBar/* app/code/CompanyName/FreeShippingBar/
```

### 2. Enable Module

```bash
# Enable the module
bin/magento module:enable CompanyName_FreeShippingBar

# Run setup upgrade
bin/magento setup:upgrade

# Compile DI
bin/magento setup:di:compile

# Deploy static content (if in production mode)
bin/magento setup:static-content:deploy -f

# Clear cache
bin/magento cache:flush
```

### 3. Verify Installation

```bash
# Check module is enabled
bin/magento module:status CompanyName_FreeShippingBar

# Should show in "List of enabled modules"
```

### 4. Configure Module

1. Login to Magento Admin
2. Navigate to: **Stores → Configuration → Sales → Free Shipping Progress Bar**
3. Configure settings:
   - **Enable**: Yes
   - **Threshold Amount**: 100 (or your preferred amount)
   - **Messages**: Customize as needed
   - **Bar Color**: #10b981 (green) or your brand color

4. **Save Config**
5. **Clear Config Cache**: `bin/magento cache:clean config`

### 5. Test on Frontend

1. Go to your store frontend
2. Add products to cart
3. Navigate to `/checkout/cart`
4. You should see the free shipping progress bar!

## Configuration Examples

### Example 1: Standard Free Shipping at $50

```
Threshold Amount: 50
Message Below: Spend {amount} more for FREE shipping!
Message Reached: Congrats! You get FREE shipping! 🎉
Bar Color: #10b981
```

### Example 2: Premium Free Shipping at $150

```
Threshold Amount: 150
Message Below: Only {amount} away from FREE Premium Shipping!
Message Reached: ✨ FREE Premium Shipping unlocked!
Bar Color: #8b5cf6
```

### Example 3: Holiday Promotion

```
Threshold Amount: 75
Message Below: 🎄 Holiday Special: {amount} more for FREE shipping!
Message Reached: 🎅 Ho Ho Ho! FREE shipping is yours!
Bar Color: #ef4444
```

## Customization Quick Tips

### Change Position in Cart

Edit: `app/code/CompanyName/FreeShippingBar/view/frontend/layout/checkout_cart_index.xml`

```xml
<!-- Show at top of cart -->
<block name="free.shipping.bar" before="-" />

<!-- Show after cart items -->
<block name="free.shipping.bar" after="checkout.cart.form" />

<!-- Show in specific container -->
<referenceContainer name="cart.summary">
    <block name="free.shipping.bar" />
</referenceContainer>
```

### Custom Styling

Add to your theme's CSS:

```css
/* Make it stand out more */
.free-shipping-bar-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

/* Pulse animation when close to threshold */
.free-shipping-bar-container[data-percentage="90"] {
    animation: pulse 1s infinite;
}
```

### Multi-Currency Support

The module automatically uses store currency. No configuration needed!

## Troubleshooting

### Module not showing after installation

```bash
# Rerun setup
bin/magento setup:upgrade
bin/magento cache:flush

# Check module status
bin/magento module:status | grep FreeShipping

# Check logs
tail -f var/log/system.log
tail -f var/log/exception.log
```

### Configuration not saving

```bash
# Clear config cache
bin/magento cache:clean config

# Verify permissions
chmod -R 775 app/code/CompanyName/FreeShippingBar
chown -R www-data:www-data app/code/CompanyName/FreeShippingBar
```

### Progress bar not updating

1. Check browser console for errors
2. Verify Hyvä theme is active
3. Ensure Alpine.js is loaded (part of Hyvä)
4. Clear browser cache

## Uninstallation

```bash
# Disable module
bin/magento module:disable CompanyName_FreeShippingBar

# Remove files
rm -rf app/code/CompanyName/FreeShippingBar

# Run setup upgrade
bin/magento setup:upgrade

# Clear cache
bin/magento cache:flush
```

## Next Steps

- Customize messages for your brand
- Adjust threshold based on shipping costs
- Test with different cart values
- Integrate with your shipping methods
- Add translations for multi-language stores

## Support

For issues or questions:
- Check README.md for detailed documentation
- Review code in `ViewModel/FreeShipping.php`
- Inspect template in `view/frontend/templates/cart/freeshipping-bar.phtml`

Happy coding! 🚀
