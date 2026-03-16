# Vedarr Construction Cost Calculator

A premium, dynamic Gutenberg block for WordPress and WooCommerce that calculates house construction costs based on product area and customizable tier-based multipliers.

![WordPress Version](https://img.shields.io/badge/WordPress-6.0%2B-blue.svg)
![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-8892BF.svg)
![License](https://img.shields.io/badge/License-GPL--2.0-green.svg)

## 🏗️ Overview

The **Vedarr Construction Cost Calculator** provides an interactive way for customers to estimate construction budgets directly on WooCommerce product pages. It features a sleek, tabbed interface (Basic, Standard, Luxury) with liquid-responsive typography and premium SVG iconography.

## ✨ Features

- **Dynamic Calculations:** Real-time cost updates as users switch quality tiers.
- **Manual Area Fallback:** If the ACF 'area' field is missing, a frontend input allows users to enter their own area, with real-time recalculation.
- **ACF Integration:** Pulls the primary house area from a configurable Advanced Custom Fields (ACF) field.
- **Cross-Page Support:** Works on WooCommerce products, regular WordPress Pages, and Posts.
- **Smart Multipliers:** 
  - Manage global defaults in the Gutenberg block settings.
  - Override specific items (e.g., Roof, Plumbing) per-product using ACF fields.
- **Premium UI:** 
  - Fluid typography using CSS `clamp()` for perfect display on any device.
  - Custom "Stone" color palette for a sophisticated architectural aesthetic.
  - SVG house icons for each construction tier.
- **Interactive Recalculation:** JavaScript-driven updates for manual area changes without page reloads.
- **Admin Debug Mode:** Access detailed calculation logic by adding `?debug_ccc=1` to the URL (for admins only).

## 🧮 How It Works

### 1. The Input
The plugin checks the current WooCommerce product or page for an ACF field (default slug: `area`). If the field is missing or empty, it displays a manual input field on the frontend (defaulting to 180).

### 2. The Multipliers
Costs per unit area are defined for 9 categories across 3 tiers:
- **Tiers:** Basic, Standard, Luxury.
- **Categories:** Substructure, Superstructure, Roof, Doors, Windows, Finishes, Decorations, Plumbing, Electrical.

### 3. The Logic
$$\text{Total Cost} = Area \times \sum (\text{Tier Category Multipliers})$$

The plugin prioritizes values in this order:
1. **ACF Override:** If an ACF field named `{tier}_{category}` exists (e.g., `luxury_roof`), it uses that value.
2. **Block Settings:** If no ACF field is found, it uses the value defined in the Gutenberg block sidebar.

## 🚀 Installation

1. Download or clone this repository into your `/wp-content/plugins/` directory.
2. Activate the plugin in the WordPress Dashboard.
3. Ensure **Advanced Custom Fields (ACF)** and **WooCommerce** are installed and active.
4. Add a numeric field with the slug `area` to your Products in ACF.

## ⚙️ Configuration

1. Edit a WooCommerce product and add the **Vedarr Construction Cost Calculator** block.
2. Use the **Block Sidebar** to:
   - Change the `Area Field Name` if your ACF slug is different.
   - Adjust the default multipliers for each tier.
3. (Optional) Create ACF fields following the naming convention `tier_category` (e.g., `basic_substructure`) to provide unique costs for specific products.

## 🛠️ Development

If you want to modify the block's editor interface:

```bash
# Install dependencies
npm install

# Watch for changes during development
npm run start

# Build for production
npm run build
```

---

*Developed by Vedarr*
