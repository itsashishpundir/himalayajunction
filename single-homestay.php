<?php
/**
 * The template for displaying single homestay
 * Classic layout with hero image, main content, and sidebar
 *
 * @package HimalayanMart
 */

get_header();
the_post();

// Get customizer settings
$sidebar_position = get_theme_mod('hm_single_homestay_sidebar', 'right');
$title_color      = get_theme_mod('hm_single_homestay_title_color', '#ffffff');
$overlay_opacity  = get_theme_mod('hm_single_homestay_overlay', 50);
$show_breadcrumb  = get_theme_mod('hm_homestay_show_breadcrumb', true);
$show_amenities   = get_theme_mod('hm_homestay_show_amenities', true);
$show_map         = get_theme_mod('hm_homestay_show_map', true);
$show_booking     = get_theme_mod('hm_homestay_show_booking', true);
$show_host        = get_theme_mod('hm_homestay_show_host', true);
$show_related     = get_theme_mod('hm_homestay_show_related', true);
$related_count    = get_theme_mod('hm_homestay_related_count', 4);

// Get all meta data
$gallery_ids  = get_post_meta(get_the_ID(), '_homestay_gallery', true);
$gallery_ids  = $gallery_ids ? explode(',', $gallery_ids) : array();
$price        = get_post_meta(get_the_ID(), '_homestay_price_per_night', true);
$guests       = get_post_meta(get_the_ID(), '_homestay_max_guests', true);
$bedrooms     = get_post_meta(get_the_ID(), '_homestay_bedrooms', true);
$bathrooms    = get_post_meta(get_the_ID(), '_homestay_bathrooms', true);
$rating       = get_post_meta(get_the_ID(), '_homestay_rating', true);
$size         = get_post_meta(get_the_ID(), '_homestay_size', true);
$checkin      = get_post_meta(get_the_ID(), '_homestay_checkin_time', true);
$checkout     = get_post_meta(get_the_ID(), '_homestay_checkout_time', true);
$contact      = get_post_meta(get_the_ID(), '_homestay_contact_whatsapp', true);
$email        = get_post_meta(get_the_ID(), '_homestay_contact_email', true);
$host_name    = get_post_meta(get_the_ID(), '_homestay_host_name', true);
$host_phone   = get_post_meta(get_the_ID(), '_homestay_host_phone', true);
$address      = get_post_meta(get_the_ID(), '_homestay_full_address', true);
$map          = get_post_meta(get_the_ID(), '_homestay_google_map_embed', true);
$attractions  = get_post_meta(get_the_ID(), '_homestay_nearby_attractions', true);
$rules_dos    = get_post_meta(get_the_ID(), '_homestay_rules_dos', true);
$rules_donts  = get_post_meta(get_the_ID(), '_homestay_rules_donts', true);
$term_rules_legacy = get_post_meta(get_the_ID(), '_homestay_house_rules', true);
$cancellation = get_post_meta(get_the_ID(), '_homestay_cancellation_policy', true);

// Get taxonomies
$types     = get_the_terms(get_the_ID(), 'homestay_type');
$cities    = get_the_terms(get_the_ID(), 'homestay_city');
$locations = get_the_terms(get_the_ID(), 'homestay_location');

// Hero image (first gallery image or placeholder)
$hero_image = !empty($gallery_ids) ? wp_get_attachment_image_url($gallery_ids[0], 'full') : get_template_directory_uri() . '/assets/images/homestay-placeholder.jpg';

// Calculate overlay color
$overlay_rgba = 'rgba(0, 0, 0, ' . ($overlay_opacity / 100) . ')';

// Check for success messages
$enquiry_success = isset($_GET['enquiry']) && $_GET['enquiry'] === 'success';
$booking_success = isset($_GET['booking']) && $_GET['booking'] === 'success';
?>

<?php if ($enquiry_success) : ?>
<div class="hm-alert hm-alert-success" style="background: #d4edda; color: #155724; padding: 15px 20px; margin: 0; text-align: center; border-bottom: 1px solid #c3e6cb;">
    <strong><?php _e('Thank you!', 'himalayanmart'); ?></strong>
    <?php _e('Your enquiry has been submitted successfully. We will contact you shortly.', 'himalayanmart'); ?>
</div>
<?php endif; ?>

<?php if ($booking_success) : ?>
<div class="hm-alert hm-alert-success" style="background: #d4edda; color: #155724; padding: 15px 20px; margin: 0; text-align: center; border-bottom: 1px solid #c3e6cb;">
    <strong><?php _e('Thank you!', 'himalayanmart'); ?></strong>
    <?php _e('Your booking request has been submitted successfully. We will contact you shortly to confirm.', 'himalayanmart'); ?>
</div>
<?php endif; ?>

<style>
    .hm-single-hero-title { color: <?php echo esc_attr($title_color); ?>; }
    .hm-single-hero .hm-hero-overlay { background: linear-gradient(to bottom, <?php echo $overlay_rgba; ?> 0%, <?php echo $overlay_rgba; ?> 100%); }
    
    /* House Rules Styles */
    .hm-house-rules-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-top: 20px;
    }
    .hm-rules-col h3 {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.1rem;
        margin-bottom: 15px;
        border-bottom: 2px solid #eee;
        padding-bottom: 10px;
    }
    .hm-rules-col.rules-dos h3 { color: #10b981; border-color: #10b981; }
    .hm-rules-col.rules-donts h3 { color: #ef4444; border-color: #ef4444; }
    .hm-rules-list {
        list-style: none !important;
        list-style-type: none !important;
        padding: 0;
        margin: 0;
    }
    .hm-rules-list li {
        list-style: none !important;
        background: none !important;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 12px;
        font-size: 0.95rem;
        line-height: 1.5;
    }
    .hm-rules-list li svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .hm-rules-col.rules-dos li svg { color: #10b981; }
    .hm-rules-col.rules-donts li svg { color: #ef4444; }
    
    @media (max-width: 768px) {
        .hm-house-rules-grid { grid-template-columns: 1fr; gap: 20px; }
    }
    
    /* Enquiry Form Styles */
    .hm-form-row {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }
    .hm-form-group.hm-half {
        flex: 1;
        width: auto; /* Reset width if set elsewhere */
        min-width: 0; /* Prevent flex overflow */
    }
    .hm-form-group.hm-half input {
        width: 100%;
    }
</style>

<!-- Hero Section with Featured Image -->
<section class="hm-single-hero" style="background-image: url('<?php echo esc_url($hero_image); ?>');">
    <div class="hm-hero-overlay"></div>
    <div class="hm-container">
        <div class="hm-hero-content">
            <?php if ($show_breadcrumb) : ?>
            <nav class="hm-breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Home', 'himalayanmart'); ?></a>
                <span class="hm-sep">/</span>
                <a href="<?php echo esc_url(get_post_type_archive_link('homestay')); ?>"><?php _e('Homestays', 'himalayanmart'); ?></a>
                <?php if ($cities && !is_wp_error($cities)) : ?>
                    <span class="hm-sep">/</span>
                    <a href="<?php echo esc_url(get_term_link($cities[0])); ?>"><?php echo esc_html($cities[0]->name); ?></a>
                <?php endif; ?>
                <span class="hm-sep">/</span>
                <span class="hm-current"><?php the_title(); ?></span>
            </nav>
            <?php endif; ?>

            <h1 class="hm-single-hero-title"><?php the_title(); ?></h1>

            <!-- Meta moved to sidebar as per request -->
            <!-- <div class="hm-hero-meta">...</div> -->

            <div class="hm-hero-stats">
                <?php if ($guests) : ?>
                    <div class="hm-stat-item">
                        <span class="dashicons dashicons-groups"></span>
                        <span><?php printf(__('%s Guests', 'himalayanmart'), esc_html($guests)); ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($bedrooms) : ?>
                    <div class="hm-stat-item">
                        <span class="dashicons dashicons-admin-home"></span>
                        <span><?php printf(__('%s Bedrooms', 'himalayanmart'), esc_html($bedrooms)); ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($bathrooms) : ?>
                    <div class="hm-stat-item">
                        <span class="dashicons dashicons-admin-appearance"></span>
                        <span><?php printf(__('%s Bathrooms', 'himalayanmart'), esc_html($bathrooms)); ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($size) : ?>
                    <div class="hm-stat-item">
                        <span class="dashicons dashicons-editor-expand"></span>
                        <span><?php echo esc_html($size); ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<main id="primary" class="site-main hm-single-homestay">
    <div class="hm-container">
        <div class="hm-content-wrapper <?php echo esc_attr('sidebar-' . $sidebar_position); ?>">

            <!-- Main Content Area -->
            <article class="hm-main-content">

                <?php if (!empty($gallery_ids) && count($gallery_ids) > 1) : ?>
                <!-- Gallery Section -->
                <section class="hm-section hm-gallery-section">
                    <h2 class="hm-section-title">
                        <span class="dashicons dashicons-format-gallery"></span>
                        <?php _e('Photo Gallery', 'himalayanmart'); ?>
                    </h2>
                    <div class="hm-section-content">
                        <div class="hm-gallery-grid">
                            <?php 
                            // Skip the first image (used as hero) and display remaining gallery images
                            $gallery_images = array_slice($gallery_ids, 1);
                            foreach ($gallery_images as $image_id) :
                                $image_url = wp_get_attachment_image_url($image_id, 'full');
                                $image_thumb = wp_get_attachment_image_url($image_id, 'medium_large');
                                $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                                $image_caption = wp_get_attachment_caption($image_id);
                            ?>
                                <a href="<?php echo esc_url($image_url); ?>" 
                                   class="hm-gallery-item glightbox" 
                                   data-gallery="homestay-gallery"
                                   data-glightbox="description: <?php echo esc_attr($image_caption ? $image_caption : get_the_title()); ?>">
                                    <img src="<?php echo esc_url($image_thumb); ?>" 
                                         alt="<?php echo esc_attr($image_alt ? $image_alt : get_the_title()); ?>" 
                                         loading="lazy">
                                    <div class="hm-gallery-overlay">
                                        <span class="dashicons dashicons-search"></span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
                <?php endif; ?>

                <!-- Description Section -->
                <section class="hm-section hm-description">
                    <h2 class="hm-section-title">
                        <span class="dashicons dashicons-welcome-write-blog"></span>
                        <?php _e('About This Property', 'himalayanmart'); ?>
                    </h2>
                    <div class="hm-section-content">
                        <?php the_content(); ?>
                    </div>
                </section>

                <!-- House Rules Section -->
                <?php if ($rules_dos || $rules_donts || $term_rules_legacy) : ?>
                <section class="hm-section hm-house-rules">
                    <h2 class="hm-section-title">
                        <span class="dashicons dashicons-clipboard"></span>
                        <?php _e('House Rules', 'himalayanmart'); ?>
                    </h2>
                    <div class="hm-section-content">
                        <?php if ($rules_dos || $rules_donts) : ?>
                            <div class="hm-house-rules-grid">
                                <?php if ($rules_dos) : 
                                    $dos_list = is_array($rules_dos) ? $rules_dos : explode("\n", (string)$rules_dos);
                                ?>
                                <div class="hm-rules-col rules-dos">
                                    <h3>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                        <?php _e('Do\'s', 'himalayanmart'); ?>
                                    </h3>
                                    <ul class="hm-rules-list">
                                        <?php foreach ($dos_list as $item) : if(trim($item)): ?>
                                            <li>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                <span><?php echo esc_html(trim($item)); ?></span>
                                            </li>
                                        <?php endif; endforeach; ?>
                                    </ul>
                                </div>
                                <?php endif; ?>

                                <?php if ($rules_donts) : 
                                    $donts_list = is_array($rules_donts) ? $rules_donts : explode("\n", (string)$rules_donts);
                                ?>
                                <div class="hm-rules-col rules-donts">
                                    <h3>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                                        <?php _e('Don\'ts', 'himalayanmart'); ?>
                                    </h3>
                                    <ul class="hm-rules-list">
                                        <?php foreach ($donts_list as $item) : if(trim($item)): ?>
                                            <li>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                <span><?php echo esc_html(trim($item)); ?></span>
                                            </li>
                                        <?php endif; endforeach; ?>
                                    </ul>
                                </div>
                                <?php endif; ?>
                            </div>
                        <?php elseif ($term_rules_legacy) : ?>
                            <div class="hm-rules-content">
                                <?php echo nl2br(esc_html($term_rules_legacy)); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
                <?php endif; ?>

                <?php if ($show_amenities) : ?>
                <!-- Amenities Section -->
                <section class="hm-section hm-amenities">
                    <h2 class="hm-section-title">
                        <span class="dashicons dashicons-yes-alt"></span>
                        <?php _e('Amenities & Facilities', 'himalayanmart'); ?>
                    </h2>
                    <div class="hm-section-content">
                        <?php
                        if (function_exists('himalayanmart_display_amenities')) {
                            himalayanmart_display_amenities();
                        }
                        ?>
                    </div>
                </section>
                <?php endif; ?>

                <!-- Location Section -->
                <section class="hm-section">
                    <h2 class="hm-section-title">
                        <span class="dashicons dashicons-location-alt"></span>
                        <?php _e('Location', 'himalayanmart'); ?>
                    </h2>
                    <div class="hm-section-content">
                        <?php if ($address) : ?>
                            <div class="hm-attractions-list">
                                <p><?php echo nl2br(esc_html($address)); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <?php if ($attractions) : ?>
                <!-- Nearby Attractions Section -->
                <section class="hm-section hm-attractions">
                    <h2 class="hm-section-title">
                        <span class="dashicons dashicons-palmtree"></span>
                        <?php _e('Nearby Attractions', 'himalayanmart'); ?>
                    </h2>
                    <div class="hm-section-content">
                        <div class="hm-attractions-list">
                            <?php 
                            if (!empty($attractions)) {
                                $attraction_items = is_array($attractions) ? $attractions : explode(PHP_EOL, $attractions);
                                ?>
                                <ul class="hm-list-unstyled">
                                    <?php foreach ($attraction_items as $item) : 
                                        $item = trim($item);
                                        if (empty($item)) continue;
                                    ?>
                                        <li><?php echo esc_html($item); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </section>
                <?php endif; ?>

                <?php if ($cancellation) : ?>
                <!-- Cancellation Policy Section -->
                <section class="hm-section hm-cancellation">
                    <h2 class="hm-section-title">
                        <span class="dashicons dashicons-warning"></span>
                        <?php _e('Cancellation Policy', 'himalayanmart'); ?>
                    </h2>
                    <div class="hm-section-content">
                        <div class="hm-cancellation-content">
                            <p><?php echo nl2br(esc_html($cancellation)); ?></p>
                        </div>
                    </div>
                </section>
                <?php endif; ?>

                <?php if ($show_map && $map) : ?>
                <!-- Map Section -->
                <section class="hm-section hm-map-section">
                    <h2 class="hm-section-title">
                        <span class="dashicons dashicons-location"></span>
                        <?php _e('Location Map', 'himalayanmart'); ?>
                    </h2>
                    <div class="hm-section-content">
                        <div class="hm-map-container">
                            <?php echo wp_kses($map, array(
                                'iframe' => array(
                                    'src' => true,
                                    'width' => true,
                                    'height' => true,
                                    'frameborder' => true,
                                    'style' => true,
                                    'allowfullscreen' => true,
                                    'loading' => true,
                                    'referrerpolicy' => true,
                                ),
                            )); ?>
                        </div>
                    </div>
                </section>
                <?php endif; ?>

            </article>

            <!-- Sidebar -->
            <aside class="hm-sidebar">

                <!-- Price Card -->
                <?php if ($price) : ?>
                <div class="hm-sidebar-card hm-price-card">
                    <div class="hm-price-display">
                        <span class="hm-currency">₹</span>
                        <span class="hm-amount"><?php echo esc_html(number_format($price)); ?></span>
                        <span class="hm-per-night"><?php _e('Per Night', 'himalayanmart'); ?></span>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($show_host && ($host_name || $contact || $email)) : ?>
                <!-- Host Details Card -->
                <div class="hm-sidebar-card hm-host-card">
                    <h3 class="hm-card-title">
                        <span class="dashicons dashicons-admin-users"></span>
                        <?php _e('Host Details', 'himalayanmart'); ?>
                    </h3>
                    <div class="hm-card-content">
                        <?php if ($host_name) : ?>
                            <div class="hm-host-info">
                                <div class="hm-host-avatar">
                                    <span class="dashicons dashicons-admin-users"></span>
                                </div>
                                <div class="hm-host-details">
                                    <strong class="hm-host-name"><?php echo esc_html($host_name); ?></strong>
                                    <span class="hm-host-label"><?php _e('Property Host', 'himalayanmart'); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="hm-contact-list">
                            <?php if ($contact) : ?>
                                <a href="https://wa.me/<?php echo esc_attr(preg_replace('/\D+/', '', $contact)); ?>" target="_blank" class="hm-contact-item hm-whatsapp">
                                    <span class="dashicons dashicons-whatsapp"></span>
                                    <span><?php echo esc_html($contact); ?></span>
                                </a>
                            <?php endif; ?>

                            <?php if ($email) : ?>
                                <a href="mailto:<?php echo esc_attr($email); ?>" class="hm-contact-item hm-email">
                                    <span class="dashicons dashicons-email"></span>
                                    <span><?php echo esc_html($email); ?></span>
                                </a>
                            <?php endif; ?>

                            <?php if ($host_phone) : ?>
                                <a href="tel:<?php echo esc_attr($host_phone); ?>" class="hm-contact-item hm-phone">
                                    <span class="dashicons dashicons-phone"></span>
                                    <span><?php echo esc_html($host_phone); ?></span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Property Details Card -->
                <div class="hm-sidebar-card hm-details-card">
                    <h3 class="hm-card-title">
                        <span class="dashicons dashicons-admin-home"></span>
                        <?php _e('Property Details', 'himalayanmart'); ?>
                    </h3>
                    <div class="hm-card-content">
                        <ul class="hm-details-list">
                            <?php if ($cities && !is_wp_error($cities)) : ?>
                                <li>
                                    <span class="hm-detail-label"><?php _e('Location', 'himalayanmart'); ?></span>
                                    <span class="hm-detail-value">
                                        <a href="<?php echo esc_url(get_term_link($cities[0])); ?>">
                                            <?php echo esc_html($cities[0]->name); ?>
                                        </a>
                                    </span>
                                </li>
                            <?php endif; ?>

                            <?php if ($rating) : ?>
                                <li>
                                    <span class="hm-detail-label"><?php _e('Rating', 'himalayanmart'); ?></span>
                                    <span class="hm-detail-value hm-sidebar-rating">
                                        <?php for ($i = 1; $i <= 5; $i++) : ?>
                                            <span class="star <?php echo $i <= $rating ? 'filled' : ''; ?>" style="color: #f1c40f;">★</span>
                                        <?php endfor; ?>
                                        <span class="rating-text" style="font-size: 0.9em; color: #666;">(<?php echo esc_html($rating); ?>/5)</span>
                                    </span>
                                </li>
                            <?php endif; ?>

                            <?php if ($types && !is_wp_error($types)) : ?>
                                <li>
                                    <span class="hm-detail-label"><?php _e('Property Type', 'himalayanmart'); ?></span>
                                    <span class="hm-detail-value">
                                        <a href="<?php echo esc_url(get_term_link($types[0])); ?>">
                                            <?php echo esc_html($types[0]->name); ?>
                                        </a>
                                    </span>
                                </li>
                            <?php endif; ?>

                            <?php if ($bedrooms) : ?>
                                <li>
                                    <span class="hm-detail-label"><?php _e('Bedrooms', 'himalayanmart'); ?></span>
                                    <span class="hm-detail-value"><?php echo esc_html($bedrooms); ?></span>
                                </li>
                            <?php endif; ?>

                            <?php if ($bathrooms) : ?>
                                <li>
                                    <span class="hm-detail-label"><?php _e('Bathrooms', 'himalayanmart'); ?></span>
                                    <span class="hm-detail-value"><?php echo esc_html($bathrooms); ?></span>
                                </li>
                            <?php endif; ?>

                            <?php if ($guests) : ?>
                                <li>
                                    <span class="hm-detail-label"><?php _e('Max Guests', 'himalayanmart'); ?></span>
                                    <span class="hm-detail-value"><?php echo esc_html($guests); ?></span>
                                </li>
                            <?php endif; ?>

                            <?php if ($size) : ?>
                                <li>
                                    <span class="hm-detail-label"><?php _e('Property Size', 'himalayanmart'); ?></span>
                                    <span class="hm-detail-value"><?php echo esc_html($size); ?></span>
                                </li>
                            <?php endif; ?>

                            <?php if ($checkin) : ?>
                                <li>
                                    <span class="hm-detail-label"><?php _e('Check-in Time', 'himalayanmart'); ?></span>
                                    <span class="hm-detail-value"><?php echo esc_html($checkin); ?></span>
                                </li>
                            <?php endif; ?>

                            <?php if ($checkout) : ?>
                                <li>
                                    <span class="hm-detail-label"><?php _e('Check-out Time', 'himalayanmart'); ?></span>
                                    <span class="hm-detail-value"><?php echo esc_html($checkout); ?></span>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <?php if ($show_booking) : ?>
                <!-- Enquiry Form Card -->
                <div class="hm-sidebar-card hm-enquiry-card">
                    <h3 class="hm-card-title">
                        <span class="dashicons dashicons-email-alt"></span>
                        <?php _e('Send Enquiry', 'himalayanmart'); ?>
                    </h3>
                    <div class="hm-card-content">
                        <form class="hm-enquiry-form" method="post" action="">
                            <?php wp_nonce_field('homestay_enquiry', 'homestay_enquiry_nonce'); ?>
                            <input type="hidden" name="homestay_id" value="<?php echo get_the_ID(); ?>">
                            <input type="hidden" name="homestay_title" value="<?php the_title_attribute(); ?>">

                            <div class="hm-form-group">
                                <label for="enquiry_name"><?php _e('Your Name', 'himalayanmart'); ?> *</label>
                                <input type="text" id="enquiry_name" name="enquiry_name" required placeholder="<?php esc_attr_e('Enter your name', 'himalayanmart'); ?>">
                            </div>

                            <div class="hm-form-group">
                                <label for="enquiry_email"><?php _e('Email Address', 'himalayanmart'); ?> *</label>
                                <input type="email" id="enquiry_email" name="enquiry_email" required placeholder="<?php esc_attr_e('Enter your email', 'himalayanmart'); ?>">
                            </div>

                            <div class="hm-form-group">
                                <label for="enquiry_phone"><?php _e('Phone Number', 'himalayanmart'); ?></label>
                                <input type="tel" id="enquiry_phone" name="enquiry_phone" placeholder="<?php esc_attr_e('Enter your phone', 'himalayanmart'); ?>">
                            </div>

                            <div class="hm-form-row">
                                <div class="hm-form-group hm-half">
                                    <label for="enquiry_checkin"><?php _e('Check-in', 'himalayanmart'); ?></label>
                                    <input type="date" id="enquiry_checkin" name="enquiry_checkin">
                                </div>
                                <div class="hm-form-group hm-half">
                                    <label for="enquiry_checkout"><?php _e('Check-out', 'himalayanmart'); ?></label>
                                    <input type="date" id="enquiry_checkout" name="enquiry_checkout">
                                </div>
                            </div>

                            <div class="hm-form-group">
                                <label for="enquiry_guests"><?php _e('Number of Guests', 'himalayanmart'); ?></label>
                                <select id="enquiry_guests" name="enquiry_guests">
                                    <?php for ($i = 1; $i <= ($guests ?: 10); $i++) : ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?> <?php echo $i === 1 ? __('Guest', 'himalayanmart') : __('Guests', 'himalayanmart'); ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div class="hm-form-group">
                                <label for="enquiry_message"><?php _e('Message', 'himalayanmart'); ?></label>
                                <textarea id="enquiry_message" name="enquiry_message" rows="4" placeholder="<?php esc_attr_e('Any special requests or questions?', 'himalayanmart'); ?>"></textarea>
                            </div>

                            <button type="submit" name="submit_enquiry" class="hm-btn-primary hm-btn-full">
                                <span class="dashicons dashicons-email-alt"></span>
                                <?php _e('Send Enquiry', 'himalayanmart'); ?>
                            </button>
                        </form>
                    </div>
                </div>
                <?php endif; ?>

            </aside>

        </div>

        <?php if ($show_related) : ?>
        <!-- Related Homestays -->
        <?php
        // Get related homestays based on city or type
        $related_tax_query = array('relation' => 'OR');

        if ($cities && !is_wp_error($cities)) {
            $related_tax_query[] = array(
                'taxonomy' => 'homestay_city',
                'field'    => 'term_id',
                'terms'    => $cities[0]->term_id,
            );
        }

        if ($types && !is_wp_error($types)) {
            $related_tax_query[] = array(
                'taxonomy' => 'homestay_type',
                'field'    => 'term_id',
                'terms'    => $types[0]->term_id,
            );
        }

        $related_args = array(
            'post_type'      => 'homestay',
            'posts_per_page' => 3,
            'post__not_in'   => array(get_the_ID()),
            'orderby'        => 'rand',
        );

        if (count($related_tax_query) > 1) {
            $related_args['tax_query'] = $related_tax_query;
        }

        $related_query = new WP_Query($related_args);

        if ($related_query->have_posts()) :
        ?>
        <section class="hm-related-section">
            <h2 class="hm-related-title">
                <span class="dashicons dashicons-admin-multisite"></span>
                <?php _e('Similar Properties You May Like', 'himalayanmart'); ?>
            </h2>
            <div class="hm-related-row">
                <?php while ($related_query->have_posts()) : $related_query->the_post();
                    $rel_price    = get_post_meta(get_the_ID(), '_homestay_price_per_night', true);
                    $rel_guests   = get_post_meta(get_the_ID(), '_homestay_max_guests', true);
                    $rel_bedrooms = get_post_meta(get_the_ID(), '_homestay_bedrooms', true);
                    $rel_rating   = get_post_meta(get_the_ID(), '_homestay_rating', true);
                    $rel_gallery  = get_post_meta(get_the_ID(), '_homestay_gallery', true);
                    $rel_gallery  = $rel_gallery ? explode(',', $rel_gallery) : array();
                    $rel_image    = !empty($rel_gallery) ? wp_get_attachment_image_url($rel_gallery[0], 'medium_large') : '';
                    $rel_city     = get_the_terms(get_the_ID(), 'homestay_city');
                    $rel_type     = get_the_terms(get_the_ID(), 'homestay_type');
                ?>
                <article class="hm-related-card">
                    <a href="<?php the_permalink(); ?>" class="hm-card-link">
                        <div class="hm-card-image">
                            <?php if ($rel_image) : ?>
                                <img src="<?php echo esc_url($rel_image); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                            <?php else : ?>
                                <div class="hm-placeholder">
                                    <span class="dashicons dashicons-format-image"></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($rel_type && !is_wp_error($rel_type)) : ?>
                                <span class="hm-card-badge"><?php echo esc_html($rel_type[0]->name); ?></span>
                            <?php endif; ?>

                            <?php if ($rel_price) : ?>
                                <div class="hm-card-price-tag">
                                    <span class="amount">₹<?php echo esc_html(number_format($rel_price)); ?></span>
                                    <span class="per-night">/Night</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="hm-card-body">
                            <h3 class="hm-card-title"><?php the_title(); ?></h3>

                            <?php 
                            // Get description excerpt (120 characters)
                            $description = get_the_excerpt();
                            if (empty($description)) {
                                $description = get_the_content();
                            }
                            $description = wp_strip_all_tags($description);
                            if (strlen($description) > 120) {
                                $description = substr($description, 0, 120) . '...';
                            }
                            if (!empty($description)) :
                            ?>
                                <p class="hm-card-description"><?php echo esc_html($description); ?></p>
                            <?php endif; ?>

                            <?php if ($rel_city && !is_wp_error($rel_city)) : ?>
                                <p class="hm-card-location">
                                    <span class="dashicons dashicons-location"></span>
                                    <?php echo esc_html($rel_city[0]->name); ?>
                                </p>
                            <?php endif; ?>

                            <div class="hm-card-features">
                                <?php if ($rel_guests) : ?>
                                    <span><span class="dashicons dashicons-groups"></span> <?php echo esc_html($rel_guests); ?></span>
                                <?php endif; ?>
                                <?php if ($rel_bedrooms) : ?>
                                    <span><span class="dashicons dashicons-admin-home"></span> <?php echo esc_html($rel_bedrooms); ?></span>
                                <?php endif; ?>
                                <?php if ($rel_rating) : ?>
                                    <span class="rating"><span class="star">★</span> <?php echo esc_html($rel_rating); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </article>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </section>
        <?php endif; ?>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
