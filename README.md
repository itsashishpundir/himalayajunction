# Himalayan Mart WordPress Theme

A custom hybrid WordPress theme combining WooCommerce eCommerce with a bespoke Homestay booking system.

## 🚀 Features

- **WooCommerce Integration**: Custom wrapper and styling for seamless shop experience.
- **Homestay System**: 
    - Custom Post Type for Listings
    - Enquiry-based Booking System
    - Location & Amenity Taxonomies
    - Email Notifications for Admin & Customers
- **Performance**: Optimized for speed with conditional asset loading.
- **Responsive**: Mobile-first design.

## 🛠️ Installation

1. Upload the `himalayan-mart` folder to `/wp-content/themes/`.
2. Activate the theme via **Appearance > Themes**.
3. Install **WooCommerce** plugin (Required for shop features).

## ⚙️ Configuration

### Homestay Settings
1. Go to **Homestays > Add New**.
2. Fill in the "Homestay Details" metabox (Price, Guests, Address, etc.).
3. Add Gallery images via the standard "Add Media" button or pasting IDs.
4. Use the `[himalayanmart_booking_form]` shortcode inside the content if you want to manually place it, otherwise it appears automatically on Single Homestay pages.

### Menus
- **Primary Menu**: Main header navigation.
- **Footer Menu**: Footer links.

## 📁 Structure

- `inc/`: Core PHP logic (Setup, Enqueue, WooCommerce, Homestay).
- `template-parts/`: Reusable template components.
- `assets/`: CSS and JS files.

## 📝 Developer Notes

- All custom functions are prefixed with `himalayanmart_`.
- Homestay logic is encapsulated in `inc/homestay/`.
- Assets are enqueued in `inc/enqueue.php`.

---
© 2026 Himalayan Mart
