# Free Shipping Progress Bar for Hyvä Theme

A modern, animated free shipping progress bar module for Magento 2 with Hyvä theme support. Built with Alpine.js and Tailwind CSS.

## Features

- ✅ Real-time progress bar showing cart total vs. free shipping threshold
- ✅ **Mini-cart support** - Compact progress bar in mini-cart sidebar
- ✅ **Hyvä Checkout support** - Works with standard cart AND Hyvä Checkout
- ✅ **Auto free shipping** - Automatically applies free shipping (price: 0) when threshold is reached
- ✅ Fully configurable from Magento Admin
- ✅ Smooth Alpine.js animations
- ✅ Responsive Tailwind CSS styling with gradient effects
- ✅ Automatic updates when cart changes
- ✅ Customizable messages and colors
- ✅ Multi-store/multi-currency support
- ✅ Progress milestones (25%, 50%, 75%, 100%)
- ✅ PSR-12 compliant code
- ✅ Type-hinted PHP 8.1+

## Requirements

- Magento 2.4.4+
- PHP 8.1+
- Hyvä Theme
- Composer

## Installation

### Method 1: Manual Installation

1. Copy the module to your Magento installation:
```bash
cp -r CompanyName/FreeShippingBar app/code/CompanyName/FreeShippingBar
```

2. Enable the module:
```bash
bin/magento module:enable CompanyName_FreeShippingBar
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush
```

### Method 2: Composer Installation

Add to your `composer.json`:
```json
{
    "repositories": [
        {
            "type": "path",
            "url": "app/code/CompanyName/FreeShippingBar"
        }
    ]
}
```

Then run:
```bash
composer require companyname/module-freeshippingbar
bin/magento setup:upgrade
```

## Configuration

Navigate to: **Stores → Configuration → Sales → Free Shipping Progress Bar**

### Available Settings

| Setting | Description | Default |
|---------|-------------|---------|
| **Enable** | Enable/disable the progress bar | Yes |
| **Threshold Amount** | Minimum order amount for free shipping | 100 |
| **Message Below Threshold** | Message when cart is below threshold<br>Use `{amount}` placeholder | "Add {amount} more to unlock FREE SHIPPING!" |
| **Message When Reached** | Success message when threshold reached | "🎉 You've unlocked FREE SHIPPING!" |
| **Progress Bar Color** | Hex color code for the progress bar | #10b981 |

## Usage

The progress bar automatically appears on the cart page (`/checkout/cart`). It will:

1. Calculate the cart subtotal
2. Compare against the configured threshold
3. Display progress percentage
4. Show remaining amount needed
5. Celebrate when threshold is reached!

### Example Display

**Below Threshold:**
```
[████░░░░░░] 40%
Add $60.00 more to unlock FREE SHIPPING!
$40.00 / $100.00
```

**Threshold Reached:**
```
[██████████] 100%
🎉 You've unlocked FREE SHIPPING!
✓
```

## Hyvä Checkout Support

The module includes **full support for Hyvä Checkout**! Two layout files are provided:

### Standard Cart Page
**File**: `layout/checkout_cart_index.xml`
**Displays on**: `/checkout/cart` (standard Magento cart)

### Hyvä Checkout
**File**: `layout/hyva_checkout_components.xml`
**Displays on**: Hyvä Checkout flow
**Template**: `templates/checkout/freeshipping-bar.phtml` (enhanced version)

### Hyvä Checkout Features
The checkout template includes:
- ✨ Gradient background styling
- 📊 Progress milestones (25%, 50%, 75%, 100%)
- 💫 Shimmer animation on progress bar
- 🎯 Enhanced visual feedback
- 🔄 Automatic integration with Hyvä Checkout cart events
- 🎨 More prominent design for checkout flow

### Container Options for Hyvä Checkout

You can position the bar in different containers by editing `hyva_checkout_components.xml`:

```xml
<!-- Option 1: Before cart items (default) -->
<referenceContainer name="checkout.cart.items.before">
    <block name="free.shipping.bar.checkout" ... />
</referenceContainer>

<!-- Option 2: After cart items -->
<referenceContainer name="checkout.cart.items.after">
    <block name="free.shipping.bar.checkout" ... />
</referenceContainer>

<!-- Option 3: After shipping methods -->
<referenceContainer name="checkout.shipping.methods.after">
    <block name="free.shipping.bar.checkout" ... />
</referenceContainer>

<!-- Option 4: In cart summary -->
<referenceContainer name="checkout.cart.summary">
    <block name="free.shipping.bar.checkout" before="-" ... />
</referenceContainer>
```

## Mini-Cart Support

The module includes a **compact progress bar for the mini-cart sidebar**!

### Layout File
**File**: `layout/checkout_cart_sidebar.xml`
**Displays on**: Mini-cart sidebar (header cart)

### Features
The mini-cart template is optimized for small spaces:
- 🎯 Compact design (smaller height)
- 📊 Simple progress bar
- 💬 Short messages ("$50 to FREE shipping")
- ⚡ Fast Alpine.js updates
- 🔄 Syncs with cart updates automatically

### Template Location
`view/frontend/templates/minicart/freeshipping-bar.phtml`

## Automatic Free Shipping

When the cart subtotal reaches the configured threshold, the module **automatically applies free shipping** at checkout!

### How It Works

The module includes a **plugin** that intercepts shipping rate calculations:

1. **Customer adds products** → Cart subtotal increases
2. **Threshold reached** → Progress bar shows 100% ✅
3. **Checkout page** → Shipping price automatically set to **$0.00**
4. **All shipping methods** → Price becomes 0 (flatrate, table rate, etc.)

### Technical Implementation

**Plugin**: `Plugin/ApplyFreeShipping.php`
- Intercepts: `Magento\Quote\Model\Quote\Address\RateResult\Method::getPrice()`
- Checks threshold vs. cart subtotal
- Returns `0.0` when threshold reached
- Works with ALL shipping carriers

**Configuration**: `etc/frontend/di.xml`

### Important Notes

⚠️ **The module DOES NOT:**
- Add a new shipping method
- Modify shipping carrier configuration
- Create custom shipping rules

✅ **The module DOES:**
- Set shipping price to **0** when threshold reached
- Work with existing shipping methods
- Apply automatically at checkout
- No customer action required

### Example Flow

```
Cart Subtotal: $50    → Shipping: $10.00 (normal price)
Cart Subtotal: $100   → Shipping: $0.00 (FREE - threshold reached!)
Cart Subtotal: $150   → Shipping: $0.00 (FREE - still above threshold)
```

### Disable Auto Free Shipping

If you want the progress bar WITHOUT auto free shipping:

1. Remove plugin from `etc/frontend/di.xml`:
```xml
<type name="Magento\Quote\Model\Quote\Address\RateResult\Method">
    <plugin name="company_name_free_shipping_bar_apply_free_shipping"
            disabled="true"/>  <!-- Set to true -->
</type>
```

2. Or delete the plugin file: `Plugin/ApplyFreeShipping.php`

## Where Progress Bar Appears

The module displays progress bars in **3 locations**:

### 1. Cart Page
**Layout**: `checkout_cart_index.xml`
**Container**: `checkout.cart.form.before`
**Template**: `cart/freeshipping-bar.phtml`

### 2. Mini-Cart Sidebar
**Layout**: `checkout_cart_sidebar.xml`
**Container**: `minicart.items.before`
**Template**: `minicart/freeshipping-bar.phtml` (compact version)

### 3. Hyvä Checkout
**Layout**: `hyva_checkout_components.xml`
**Container**: `checkout.cart.items.before`
**Template**: `checkout/freeshipping-bar.phtml` (enhanced version)

## Customization

### Changing Colors

**Via Admin:**
Go to Configuration and enter hex color (e.g., `#3b82f6` for blue)

**Via Template:**
Edit `view/frontend/templates/cart/freeshipping-bar.phtml`

### Custom Messages

**Via Admin:**
Configure messages with placeholders:
- `{amount}` - Remaining amount formatted with currency

**Via Code:**
Override `ViewModel/FreeShipping.php` → `getMessage()`

### Styling

The module uses Tailwind CSS classes. Customize by:

1. **Inline styles** - Edit template directly
2. **Custom CSS** - Add to your theme's CSS file:

```css
.free-shipping-bar-container {
    /* Your custom styles */
}
```

### Position

**Change position** by editing `layout/checkout_cart_index.xml`:

```xml
<!-- Move to top of cart -->
<block name="free.shipping.bar" before="-" />

<!-- Move after cart items -->
<block name="free.shipping.bar" after="checkout.cart.form" />
```

## Integration with Hyvä Events

The module listens to Hyvä's cart update events:

```javascript
// Auto-updates when Hyvä cart changes
window.dispatchEvent(new CustomEvent('update-cart', {
    detail: { subtotal: newSubtotal }
}));
```

## File Structure

```
CompanyName/FreeShippingBar/
├── etc/
│   ├── adminhtml/
│   │   └── system.xml          # Admin configuration
│   ├── module.xml              # Module declaration
│   └── config.xml              # Default config values
├── view/frontend/
│   ├── layout/
│   │   └── checkout_cart_index.xml  # Layout injection
│   └── templates/
│       └── cart/
│           └── freeshipping-bar.phtml  # Main template
├── ViewModel/
│   └── FreeShipping.php        # Business logic
├── registration.php             # Module registration
└── README.md                    # This file
```

## Code Quality

- ✅ PSR-12 coding standards
- ✅ `declare(strict_types=1)` in all files
- ✅ Constructor property promotion with `readonly`
- ✅ Full type hints (parameters & returns)
- ✅ Dependency injection (no ObjectManager)
- ✅ Follows Magento 2 best practices

## Performance

- **Minimal overhead** - Only calculates on cart page
- **Client-side updates** - Alpine.js reactivity (no page reload)
- **Cached configuration** - Config values cached by Magento
- **No database queries** - Uses existing quote data

## Troubleshooting

### Progress bar not showing

1. Check module is enabled: `bin/magento module:status`
2. Verify configuration: **Stores → Configuration → Sales → Free Shipping Progress Bar**
3. Clear cache: `bin/magento cache:flush`
4. Check Hyvä is installed and active

### Percentage not updating

1. Ensure Hyvä theme is active
2. Check browser console for JavaScript errors
3. Verify Alpine.js is loaded (check Hyvä installation)

### Styling issues

1. Ensure Tailwind CSS is compiled (Hyvä requirement)
2. Run: `npm run build-prod` in Hyvä theme
3. Clear static content: `bin/magento setup:static-content:deploy`

## Support

For issues, questions, or contributions:
- Create an issue on GitHub
- Follow PSR-12 coding standards for contributions
- Add tests for new features

## License

Copyright © 2025 CompanyName. All rights reserved.

## Credits

Built for **Hyvä Theme** with:
- Alpine.js for reactivity
- Tailwind CSS for styling
- Modern PHP 8.1+ features
