<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package HimalayanMart
 */

get_header();
?>

<style>
    .hm-404-container {
        padding: 80px 20px;
        text-align: center;
        max-width: 600px;
        margin: 0 auto;
        min-height: 50vh; /* Reduced height slightly since content is less */
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    .hm-404-title {
        font-size: 120px;
        line-height: 1;
        font-weight: 800;
        color: #10b981; /* Brand Green */
        margin: 0;
        opacity: 0.1;
    }
    .hm-404-heading {
        font-size: 32px;
        font-weight: 700;
        margin-top: -40px;
        margin-bottom: 16px;
        color: #1f2937;
    }
    .hm-404-text {
        color: #6b7280;
        font-size: 16px;
        margin-bottom: 32px;
        line-height: 1.6;
    }
</style>

<main id="primary" class="site-main">
    <div class="hm-404-container">
        <h1 class="hm-404-title">404</h1>
        <h2 class="hm-404-heading"><?php esc_html_e( 'Lost in the Mountains?', 'himalayanmart' ); ?></h2>
        
        <p class="hm-404-text">
            <?php esc_html_e( 'It seems like you have wandered off the trail. The page you are looking for does not exist or has been moved.', 'himalayanmart' ); ?>
        </p>
    </div>
</main>

<?php
get_footer();
