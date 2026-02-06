# Project Memory: HimalayanMart Theme

## 1. Project Overview
**Name**: HimalayanMart (v1.0.0)
**Type**: Hybrid WordPress Theme
**Purpose**: Combines a **Homestay Booking System** with a **WooCommerce Store** for Himalayan products.
**Core Technologies**: 
- WordPress 6.2+
- PHP 7.4+
- WooCommerce
- Custom Post Types (Homestays)

## 2. Directory Structure & Architecture
The theme follows a modular architecture, keeping logic separated from presentation.

### root
- **`style.css`**: Theme declaration and metadata.
- **`functions.php`**: Bootstrapper. Loads modules from `inc/` and initializes the theme.
- **`index.php`, `home.php`, `archive.php`, `single.php`**: Standard core templates.
- **`woocommerce.php`**: Wrapper template for WooCommerce content.
- **`single-homestay.php`, `archive-homestay.php`**: Custom templates for the Homestay CPT.

### /inc (Backend Logic)
Logic is compartmentalized by feature:
- **`homestay/`**: The core Homestay Booking engine.
    - `loader.php`: Registry for the module.
    - `cpt-homestay.php`: Registers `homestay` post type.
    - `booking-handler.php`: Logic for processing bookings.
    - `ajax-handlers.php`: Dynamic frontend interactions.
- **`woocommerce.php`**: Theme support setup, image sizing, hook overrides, and query filters (Price, Tag, On Sale).
- **`customizer/`**: Files for the WordPress Customizer options (Header, Footer, Blog, Global Styling).
- **`setup.php`**: Theme support registries (`title-tag`, `custom-logo`, `woocommerce`, `menus`).
- **`enqueue.php`**: Asset loading (CSS/JS).
- **`helpers.php`**: Utility functions.

### /woocommerce (Frontend Overrides)
Contains template overrides for WooCommerce files to match the theme's design.

### /assets
Contains compiled CSS, JavaScript, and image assets.

## 3. Key Features
### A. Homestay Module
- **Custom Post Type**: `homestay`
- **Booking System**: Custom booking logic (`booking-cpt.php`, `booking-handler.php`).
- **Search/Filtering**: Custom AJAX-driven search or filtering capability.

### B. WooCommerce Integration
- **Grid Layout**: Customized via `himalayanmart_woocommerce_setup` (default 4 cols).
- **Filtering**: Custom implementation in `pre_get_posts` for Price Range, Tags, and "On Sale" status.
- **Mini Cart**: AJAX fragment updates for the cart icon.

### C. Theme Customization
- Extensive use of the Native WordPress Customizer for settings.
- Global styling and layout features are controlled via `inc/customizer/`.

## 4. Development Guidelines
- **Logic**: Place new backend features in `inc/`.
- **Templates**: Use `template-parts/` for reusable UI components.
- **WooCommerce**: Do not edit core plugin files; use hooks in `inc/woocommerce.php` or template overrides in `woocommerce/`.
- **Assets**: Enqueue through `inc/enqueue.php`.

## 5. Current State & Recent Work
- **Context**: The user is actively developing this theme, focusing on integration between the homestay booking features and the standard ecommerce store.
- **Active Files**: `homestay/ajax-handlers.php` suggests recent work on dynamic frontend features.
