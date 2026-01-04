# 📦 Download Free Shipping Bar Module

## Available Downloads

### Version 1.1.0 - Full Featured Edition 🎉

**Release Date**: January 2025
**Compatibility**: Magento 2.4.4+ with Hyvä Theme & Hyvä Checkout

**New in v1.1.0:**
- ✨ Mini-cart sidebar support
- 🚀 Automatic free shipping application at checkout
- 📍 Optimized cart layout positioning
- 🎯 3 display locations (cart, mini-cart, checkout)

### Download Options

#### Option 1: TAR.GZ Archive (Recommended for Linux/Mac)
📥 **File**: `FreeShippingBar-v1.1.0.tar.gz` (13 KB)

```bash
# Download and extract
wget /path/to/FreeShippingBar-v1.1.0.tar.gz
tar -xzf FreeShippingBar-v1.1.0.tar.gz -C app/code/
```

#### Option 2: ZIP Archive (Recommended for Windows)
📥 **File**: `FreeShippingBar-v1.1.0.zip` (24 KB)

```bash
# Download and extract
unzip FreeShippingBar-v1.1.0.zip -d app/code/
```

## 🚀 Quick Install

### 1. Extract Module

**Linux/Mac (TAR.GZ):**
```bash
cd /path/to/magento2
tar -xzf FreeShippingBar-v1.0.0.tar.gz -C app/code/
```

**Windows (ZIP):**
```bash
cd C:\path\to\magento2
unzip FreeShippingBar-v1.0.0.zip -d app\code\
```

### 2. Enable Module

```bash
bin/magento module:enable CompanyName_FreeShippingBar
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush
```

### 3. Configure

1. Login to Magento Admin
2. Go to: **Stores → Configuration → Sales → Free Shipping Progress Bar**
3. Set your threshold (e.g., 100)
4. Customize messages and colors
5. Save & clear cache

### 4. Test

Visit your cart or Hyvä Checkout and see the progress bar in action!

## 📋 What's Included

### Module Structure
```
CompanyName/FreeShippingBar/
├── registration.php
├── composer.json
├── README.md (Full documentation)
├── INSTALL.md (Installation guide)
├── etc/
│   ├── module.xml
│   ├── config.xml
│   └── adminhtml/system.xml
├── Plugin/
│   └── ApplyFreeShipping.php (Auto free shipping)
├── ViewModel/
│   └── FreeShipping.php
└── view/frontend/
    ├── layout/
    │   ├── checkout_cart_index.xml (Standard cart)
    │   ├── checkout_cart_sidebar.xml (Mini-cart)
    │   └── hyva_checkout_components.xml (Hyvä Checkout)
    └── templates/
        ├── cart/freeshipping-bar.phtml (Cart template)
        ├── minicart/freeshipping-bar.phtml (Mini-cart compact)
        └── checkout/freeshipping-bar.phtml (Checkout template)
```

### Features Included

- ✅ **Standard Cart Support** - Works on `/checkout/cart`
- ✅ **Mini-Cart Support** - Compact progress bar in sidebar
- ✅ **Hyvä Checkout Support** - Full integration with Hyvä Checkout
- ✅ **Auto Free Shipping** - Automatically sets shipping to $0 when threshold reached
- ✅ **Admin Configuration** - Easy setup from admin panel
- ✅ **Real-time Updates** - Alpine.js powered reactivity
- ✅ **Progress Milestones** - Visual feedback at 25%, 50%, 75%, 100%
- ✅ **Gradient Styling** - Beautiful Tailwind CSS design
- ✅ **Shimmer Animation** - Engaging progress bar effect
- ✅ **Multi-currency** - Automatic currency formatting
- ✅ **Multi-store** - Store-specific configuration
- ✅ **PSR-12 Compliant** - Professional code standards
- ✅ **PHP 8.1+ Ready** - Modern PHP features

## 📚 Documentation

After extraction, find detailed documentation in:

- **README.md** - Complete feature documentation
- **INSTALL.md** - Step-by-step installation
- **MODULE_OVERVIEW.md** - Technical architecture

## 🔧 Requirements

| Requirement | Version |
|-------------|---------|
| Magento | 2.4.4+ |
| PHP | 8.1+ |
| Hyvä Theme | Latest |
| Hyvä Checkout | Optional (fully supported) |
| Alpine.js | Included in Hyvä |
| Tailwind CSS | Included in Hyvä |

## 🎯 Configuration Paths

After installation, configure at:
```
Stores → Configuration → Sales → Free Shipping Progress Bar
```

### Default Settings
- **Enabled**: Yes
- **Threshold**: 100
- **Message Below**: "Add {amount} more to unlock FREE SHIPPING!"
- **Message Reached**: "🎉 You've unlocked FREE SHIPPING!"
- **Bar Color**: #10b981 (green)

## 🐛 Troubleshooting

### Module not showing?
```bash
# Verify module is enabled
bin/magento module:status | grep FreeShipping

# Clear all caches
bin/magento cache:flush
rm -rf var/cache/* var/page_cache/* var/view_preprocessed/*
```

### Styling issues?
```bash
# Recompile Tailwind (Hyvä)
cd app/design/frontend/Hyva/your-theme
npm run build-prod

# Deploy static content
bin/magento setup:static-content:deploy -f
```

## 📞 Support

For issues or questions:
- Check **README.md** for detailed docs
- Review **INSTALL.md** for installation help
- Inspect code for customization examples

## 📄 License

Copyright © 2025 CompanyName. All rights reserved.

## 🎉 Enjoy!

Your customers will love the visual feedback as they progress towards free shipping!

**Pro Tip**: Set your threshold slightly above your average order value to encourage larger purchases! 📈
