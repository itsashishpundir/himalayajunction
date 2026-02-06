<?php
/**
 * Himalayan Mart functions and definitions
 *
 * @package HimalayanMart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

// Define theme constants
define( 'HIMALAYANMART_VERSION', '1.0.0' );
define( 'HIMALAYANMART_DIR', get_template_directory() );
define( 'HIMALAYANMART_URI', get_template_directory_uri() );

// Load core files
require_once HIMALAYANMART_DIR . '/inc/setup.php';
require_once HIMALAYANMART_DIR . '/inc/enqueue.php';
require_once HIMALAYANMART_DIR . '/inc/helpers.php';
require_once HIMALAYANMART_DIR . '/inc/hooks.php';
require_once HIMALAYANMART_DIR . '/inc/security.php';
require_once HIMALAYANMART_DIR . '/inc/performance.php';
require_once HIMALAYANMART_DIR . '/inc/widgets.php';
require_once HIMALAYANMART_DIR . '/inc/admin-login.php';

// Disable block-based widget editor - use classic widgets screen
// This allows adding unlimited widgets without restrictions
add_filter( 'use_widgets_block_editor', '__return_false' );

// Load Homestay module
require_once HIMALAYANMART_DIR . '/inc/homestay/loader.php';

// Load WooCommerce support if active
if ( class_exists( 'WooCommerce' ) ) {
    require_once HIMALAYANMART_DIR . '/inc/woocommerce.php';
}

// Load Customizer & Layout features
require_once HIMALAYANMART_DIR . '/inc/customizer/header-footer.php';
require_once HIMALAYANMART_DIR . '/inc/customizer/woocommerce.php';
require_once HIMALAYANMART_DIR . '/inc/customizer/blog.php';
require_once HIMALAYANMART_DIR . '/inc/customizer/homestay.php';
require_once HIMALAYANMART_DIR . '/inc/customizer/global-styling.php';
require_once HIMALAYANMART_DIR . '/inc/metaboxes/header-footer-override.php';

// Product FAQ & Benefits
if ( class_exists( 'WooCommerce' ) ) {
    require_once HIMALAYANMART_DIR . '/inc/product-faq.php';
    require_once HIMALAYANMART_DIR . '/inc/product-benefits.php';
}



// Temporary Permalink Fixer
add_action('init', function() {
    if (isset($_GET['fix_permalinks'])) {
        flush_rewrite_rules();
        echo 'Permalinks Flushed! You can try the links now.';
        exit;
    }
});


