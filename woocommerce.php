<?php
/**
 * The template for displaying all WooCommerce pages
 *
 * This is a catch-all template for WooCommerce if you don't want to create specific overrides.
 *
 * @package HimalayanMart
 */

get_header();

do_action('himalayanmart_before_woocommerce_content');
?>

<div class="woocommerce-container container">
    <main id="primary" class="site-main">
        <?php woocommerce_content(); ?>
    </main>
</div>

<?php
do_action('himalayanmart_after_woocommerce_content');

get_footer();
