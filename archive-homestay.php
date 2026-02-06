<?php
/**
 * The template for displaying homestay archive with sidebar filters
 *
 * @package HimalayanMart
 */

get_header();

// Get customizer settings
$show_hero           = get_theme_mod('hm_homestay_show_hero', true);
$hero_style          = get_theme_mod('hm_homestay_hero_style', 'gradient');
$hero_image          = get_theme_mod('hm_homestay_hero_image', '');
$hero_title          = get_theme_mod('hm_homestay_hero_title', __('Find Your Perfect Homestay', 'himalayanmart'));
$hero_subtitle       = get_theme_mod('hm_homestay_hero_subtitle', __('Discover authentic Himalayan hospitality in handpicked homes', 'himalayanmart'));
$show_search         = get_theme_mod('hm_homestay_hero_search', true);
$show_overlay        = get_theme_mod('hm_homestay_hero_overlay_show', true);
$overlay_color       = get_theme_mod('hm_homestay_hero_overlay_color', '#1e40af');
$overlay_opacity     = get_theme_mod('hm_homestay_hero_overlay_opacity', 50);
$layout              = get_theme_mod('hm_homestay_archive_layout', 'sidebar-left');
$show_sidebar        = get_theme_mod('hm_homestay_show_sidebar', true);
$columns             = get_theme_mod('hm_homestay_columns', 3);
$per_page            = get_theme_mod('hm_homestay_per_page', 9);
$card_style          = get_theme_mod('hm_homestay_card_style', 'standard');
$card_hover          = get_theme_mod('hm_homestay_card_hover', 'lift');
$show_rating         = get_theme_mod('hm_homestay_card_rating', true);
$show_price          = get_theme_mod('hm_homestay_card_price', true);
$show_location       = get_theme_mod('hm_homestay_card_location', true);
$show_features       = get_theme_mod('hm_homestay_card_features', true);
$cardOverlayColor    = get_theme_mod('hm_homestay_card_overlay_color', 'black');
$cardOverlayOpacity  = get_theme_mod('hm_homestay_card_overlay_opacity', 30);

// Get filter values
$selected_type = isset($_GET['type']) ? sanitize_text_field($_GET['type']) : '';
$selected_city = isset($_GET['city']) ? sanitize_text_field($_GET['city']) : '';
$min_price_filter = isset($_GET['min_price']) ? intval($_GET['min_price']) : '';
$max_price_filter = isset($_GET['max_price']) ? intval($_GET['max_price']) : '';
$guests = isset($_GET['guests']) ? intval($_GET['guests']) : '';
$bedrooms = isset($_GET['bedrooms']) ? intval($_GET['bedrooms']) : '';

// -------------------------------------------------------------
// CONTEXT FIX: If on taxonomy archive and no filter set, use current term
// -------------------------------------------------------------
if ( is_tax('homestay_city') && ! isset($_GET['city']) ) {
    $selected_city = get_queried_object()->slug;
}
if ( is_tax('homestay_type') && ! isset($_GET['type']) ) {
    $selected_type = get_queried_object()->slug;
}

// Get taxonomies for filters (defined once, used in hero search and sidebar)
$types = get_terms(array('taxonomy' => 'homestay_type', 'hide_empty' => true));
$cities = get_terms(array('taxonomy' => 'homestay_city', 'hide_empty' => true));

// Ensure arrays for foreach
if (is_wp_error($types) || !is_array($types)) {
    $types = array();
}
if (is_wp_error($cities) || !is_array($cities)) {
    $cities = array();
}

// Build hero style
// Form Action Logic: Using empty output to keep current page params
$hero_bg_style = '';
if ($hero_style === 'gradient') {
    $hero_bg_style = 'background: linear-gradient(135deg, var(--hm-homestay-hero-bg) 0%, var(--hm-homestay-hero-gradient) 100%);';
} elseif ($hero_style === 'image' && $hero_image) {
    $hero_bg_style = 'background-image: linear-gradient(135deg, rgba(59, 130, 246, 0.85), rgba(37, 99, 235, 0.9)), url(' . esc_url($hero_image) . '); background-size: cover; background-position: center;';
} elseif ($hero_style === 'minimal') {
    $hero_bg_style = 'background: var(--color-bg-light);';
}

// Logic for Taxonomy Archives
$custom_title_color = '';
$custom_subtitle_color = '';

if (is_tax('homestay_city')) {
    $term = get_queried_object();
    $prefix = get_theme_mod('hm_city_hero_prefix', '');
    $suffix = get_theme_mod('hm_city_hero_suffix', '');
    $hero_title = $prefix . ' ' . $term->name . ' ' . $suffix;
    
    // Subtitle Logic: Use custom if set, otherwise keep global default
    $custom_subtitle = get_theme_mod('hm_city_hero_subtitle', '');
    if ( ! empty($custom_subtitle) ) {
        $hero_subtitle = $custom_subtitle;
    }
    
    // City specific styles
    $term_image_id = get_term_meta($term->term_id, 'homestay_term_image', true);
    $city_img = get_theme_mod('hm_city_hero_image', '');
    
    if ($term_image_id) {
         $city_img = wp_get_attachment_image_url($term_image_id, 'full');
    }

    $city_color = get_theme_mod('hm_city_hero_color', '#3b82f6');
    if ($city_img) {
        $hero_bg_style = 'background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url(' . esc_url($city_img) . '); background-size: cover; background-position: center;';
    } else {
        $hero_bg_style = 'background-color: var(--hm-city-hero-color);';
    }
    $custom_title_color = 'color: var(--hm-city-hero-title-color) !important; text-shadow: none !important;';
    $custom_subtitle_color = 'color: var(--hm-city-hero-subtitle-color) !important;';

} elseif (is_tax('homestay_type')) {
    $term = get_queried_object();
    $prefix = get_theme_mod('hm_type_hero_prefix', '');
    $suffix = get_theme_mod('hm_type_hero_suffix', '');
    $hero_title = $prefix . ' ' . $term->name . ' ' . $suffix;
    
    // Subtitle Logic: Use custom if set, otherwise keep global default
    $custom_subtitle = get_theme_mod('hm_type_hero_subtitle', '');
    if ( ! empty($custom_subtitle) ) {
        $hero_subtitle = $custom_subtitle;
    }

    // Type specific styles
    $term_image_id = get_term_meta($term->term_id, 'homestay_term_image', true);
    $type_img = get_theme_mod('hm_type_hero_image', '');
    
    if ($term_image_id) {
         $type_img = wp_get_attachment_image_url($term_image_id, 'full');
    }

    if ($type_img) {
        $hero_bg_style = 'background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url(' . esc_url($type_img) . '); background-size: cover; background-position: center;';
    } else {
        $hero_bg_style = 'background-color: var(--hm-type-hero-color);';
    }
    $custom_title_color = 'color: var(--hm-type-hero-title-color) !important; text-shadow: none !important;';
    $custom_subtitle_color = 'color: var(--hm-type-hero-subtitle-color) !important;';
}

// Layout class
$layout_class = 'hm-homestay-layout';
if ($layout === 'sidebar-right') {
    $layout_class .= ' sidebar-right';
} elseif ($layout === 'no-sidebar' || !$show_sidebar) {
    $layout_class .= ' no-sidebar';
}
?>

<?php if ($show_hero) : ?>
<!-- Archive Hero -->
<section class="hm-archive-hero <?php echo esc_attr($hero_style); ?>" style="<?php echo esc_attr($hero_bg_style); ?>">
    <?php if ($show_overlay) : ?>
    <div class="hm-archive-hero-overlay"></div>
    <?php endif; ?>
    <div class="hm-container">
        <div class="hm-hero-inner">
            <h1 class="hm-archive-title" style="<?php echo esc_attr($custom_title_color); ?>">
                <?php echo esc_html($hero_title); ?>
            </h1>
            <?php if ($hero_subtitle): ?>
                <p class="hm-archive-subtitle" style="<?php echo esc_attr($custom_subtitle_color); ?>">
                    <?php echo esc_html($hero_subtitle); ?>
                </p>
            <?php endif; ?>

            <?php if ($show_search) : ?>
            <!-- Quick Search Bar -->
            <form method="GET" action="<?php echo esc_url(get_post_type_archive_link('homestay')); ?>" class="hm-hero-search">
                <div class="hm-search-field">
                    <span class="dashicons dashicons-location"></span>
                    <select name="city">
                        <option value=""><?php _e('All Destinations', 'himalayanmart'); ?></option>
                        <?php foreach ($cities as $city) : ?>
                            <option value="<?php echo esc_attr($city->slug); ?>" <?php selected($selected_city, $city->slug); ?>><?php echo esc_html($city->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="hm-search-field">
                    <span class="dashicons dashicons-admin-home"></span>
                    <select name="type">
                        <option value=""><?php _e('All Types', 'himalayanmart'); ?></option>
                        <?php foreach ($types as $type) : ?>
                            <option value="<?php echo esc_attr($type->slug); ?>" <?php selected($selected_type, $type->slug); ?>><?php echo esc_html($type->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="hm-search-field">
                    <span class="dashicons dashicons-groups"></span>
                    <select name="guests">
                        <option value=""><?php _e('Guests', 'himalayanmart'); ?></option>
                        <?php for ($i = 1; $i <= 10; $i++) : ?>
                            <option value="<?php echo $i; ?>" <?php selected($guests, $i); ?>><?php echo $i; ?>+ <?php _e('Guests', 'himalayanmart'); ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <button type="submit" class="hm-search-btn">
                    <span class="dashicons dashicons-search"></span>
                    <?php _e('Search', 'himalayanmart'); ?>
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
// ============================================================
// TOP DESCRIPTION SECTION (Full Width)
// ============================================================
$desc_pos = get_theme_mod('hm_homestay_archive_desc_pos', 'top');
$desc_padding = get_theme_mod('hm_homestay_archive_desc_padding', '40px 0');
$desc_bg = get_theme_mod('hm_homestay_archive_desc_bg', '#f9fafb');

// Calculate Description Content
$archive_desc_html = '';
if (is_tax() || is_archive()) {
    $term_id = get_queried_object_id();
    $rich_desc = get_term_meta($term_id, 'homestay_archive_description', true);
    
    if (!empty($rich_desc)) {
        $archive_desc_html = do_shortcode(wpautop($rich_desc));
    } else {
        $archive_desc_html = get_the_archive_description();
    }
}

// Output Top Description
if ($desc_pos === 'top' && !empty($archive_desc_html)) :
?>
<section class="hm-fullwidth-description" style="background-color: <?php echo esc_attr($desc_bg); ?>; padding: <?php echo esc_attr($desc_padding); ?>; border-bottom: 1px solid #eee;">
    <div class="hm-container">
        <div class="hm-archive-description hm-desc-top" style="max-width: 100%;">
            <?php echo $archive_desc_html; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<main id="primary" class="site-main">
    <div class="hm-container">

        <!-- Mobile Filter Toggle Bar -->
        <?php if ($show_sidebar) : ?>
        <div class="hm-mobile-filter-bar">
            <button type="button" class="hm-filter-toggle-btn" id="hmFilterToggle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="4" y1="21" x2="4" y2="14"></line>
                    <line x1="4" y1="10" x2="4" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12" y2="3"></line>
                    <line x1="20" y1="21" x2="20" y2="16"></line>
                    <line x1="20" y1="12" x2="20" y2="3"></line>
                    <line x1="1" y1="14" x2="7" y2="14"></line>
                    <line x1="9" y1="8" x2="15" y2="8"></line>
                    <line x1="17" y1="16" x2="23" y2="16"></line>
                </svg>
                <?php _e('Filters', 'himalayanmart'); ?>
                <?php
                $active_filters = 0;
                if ($selected_type) $active_filters++;
                if ($selected_city) $active_filters++;
                if ($min_price_filter || $max_price_filter) $active_filters++;
                if ($guests) $active_filters++;
                if ($bedrooms) $active_filters++;
                if ($active_filters > 0) : ?>
                    <span class="hm-filter-count"><?php echo $active_filters; ?></span>
                <?php endif; ?>
            </button>
        </div>

        <!-- Mobile Filter Panel (Slide Down) -->
        <div class="hm-mobile-filter-panel" id="hmFilterPanel">
            <div class="hm-mobile-filter-header">
                <h3><?php _e('Filter Homestays', 'himalayanmart'); ?></h3>
                <button type="button" class="hm-close-filters" id="hmCloseFilters">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <form method="GET" action="" class="hm-mobile-filters-form">

                <!-- Price Range -->
                <div class="hm-mobile-filter-section">
                    <h4><?php _e('Price Range', 'himalayanmart'); ?></h4>
                    <div class="hm-price-inputs">
                        <input type="number" name="min_price" placeholder="₹ Min" value="<?php echo esc_attr($min_price_filter); ?>" min="0" step="500">
                        <span>—</span>
                        <input type="number" name="max_price" placeholder="₹ Max" value="<?php echo esc_attr($max_price_filter); ?>" min="0" step="500">
                    </div>
                </div>

                <!-- Property Type -->
                <?php if (!empty($types)) : ?>
                <div class="hm-mobile-filter-section">
                    <h4><?php _e('Property Type', 'himalayanmart'); ?></h4>
                    <div class="hm-filter-chips">
                        <?php foreach ($types as $type) : ?>
                            <label class="hm-chip <?php echo $selected_type === $type->slug ? 'active' : ''; ?>">
                                <input type="radio" name="type" value="<?php echo esc_attr($type->slug); ?>" <?php checked($selected_type, $type->slug); ?>>
                                <span><?php echo esc_html($type->name); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Destination -->
                <?php if (!empty($cities)) : ?>
                <div class="hm-mobile-filter-section">
                    <h4><?php _e('Destination', 'himalayanmart'); ?></h4>
                    <div class="hm-filter-chips">
                        <?php foreach ($cities as $city) : ?>
                            <label class="hm-chip <?php echo $selected_city === $city->slug ? 'active' : ''; ?>">
                                <input type="radio" name="city" value="<?php echo esc_attr($city->slug); ?>" <?php checked($selected_city, $city->slug); ?>>
                                <span><?php echo esc_html($city->name); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Bedrooms -->
                <div class="hm-mobile-filter-section">
                    <h4><?php _e('Bedrooms', 'himalayanmart'); ?></h4>
                    <div class="hm-filter-chips">
                        <?php for ($i = 1; $i <= 5; $i++) : ?>
                            <label class="hm-chip <?php echo $bedrooms == $i ? 'active' : ''; ?>">
                                <input type="radio" name="bedrooms" value="<?php echo $i; ?>" <?php checked($bedrooms, $i); ?>>
                                <span><?php echo $i; ?>+</span>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Guests -->
                <div class="hm-mobile-filter-section">
                    <h4><?php _e('Guests', 'himalayanmart'); ?></h4>
                    <div class="hm-filter-chips">
                        <?php for ($i = 2; $i <= 10; $i += 2) : ?>
                            <label class="hm-chip <?php echo $guests == $i ? 'active' : ''; ?>">
                                <input type="radio" name="guests" value="<?php echo $i; ?>" <?php checked($guests, $i); ?>>
                                <span><?php echo $i; ?>+</span>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Actions -->
                <div class="hm-mobile-filter-actions">
                    <a href="<?php echo esc_url(get_post_type_archive_link('homestay')); ?>" class="hm-btn-outline"><?php _e('Clear All', 'himalayanmart'); ?></a>
                    <button type="submit" class="hm-btn-primary"><?php _e('Show Results', 'himalayanmart'); ?></button>
                </div>
            </form>
        </div>
        <div class="hm-filter-overlay" id="hmFilterOverlay"></div>
        <?php endif; ?>

        <div class="<?php echo esc_attr($layout_class); ?>">

            <?php if ($show_sidebar && $layout !== 'no-sidebar') : ?>
            <!-- Sidebar Filters (Desktop) -->
            <aside class="hm-archive-sidebar">
                <div class="hm-filter-card">
                    <h3 class="hm-filter-title"><?php _e('Filter Results', 'himalayanmart'); ?></h3>
                    
                    <form method="GET" action="" class="hm-sidebar-filters">
                        
                        <!-- Price Range -->
                        <div class="hm-filter-section">
                            <h4><?php _e('Price Range', 'himalayanmart'); ?></h4>
                            <div class="hm-price-inputs">
                                <input type="number" name="min_price" placeholder="₹ Min" value="<?php echo esc_attr($min_price_filter); ?>" min="0" step="500">
                                <span>—</span>
                                <input type="number" name="max_price" placeholder="₹ Max" value="<?php echo esc_attr($max_price_filter); ?>" min="0" step="500">
                            </div>
                        </div>

                        <!-- Property Type -->
                        <div class="hm-filter-section">
                            <h4><?php _e('Property Type', 'himalayanmart'); ?></h4>
                            <div class="hm-checkbox-list">
                                <?php foreach ($types as $type) : ?>
                                    <label class="hm-checkbox">
                                        <input type="radio" name="type" value="<?php echo esc_attr($type->slug); ?>" <?php checked($selected_type, $type->slug); ?>>
                                        <span><?php echo esc_html($type->name); ?></span>
                                        <span class="hm-count">(<?php echo $type->count; ?>)</span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Bedrooms -->
                        <div class="hm-filter-section">
                            <h4><?php _e('Bedrooms', 'himalayanmart'); ?></h4>
                            <div class="hm-bedroom-btns">
                                <?php for ($i = 1; $i <= 5; $i++) : ?>
                                    <label class="hm-bed-btn <?php echo $bedrooms == $i ? 'active' : ''; ?>">
                                        <input type="radio" name="bedrooms" value="<?php echo $i; ?>" <?php checked($bedrooms, $i); ?>>
                                        <?php echo $i; ?>+
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <!-- Guests -->
                        <div class="hm-filter-section">
                            <h4><?php _e('Max Guests', 'himalayanmart'); ?></h4>
                            <select name="guests" class="hm-select-full">
                                <option value=""><?php _e('Any', 'himalayanmart'); ?></option>
                                <?php for ($i = 1; $i <= 15; $i++) : ?>
                                    <option value="<?php echo $i; ?>" <?php selected($guests, $i); ?>><?php echo $i; ?>+ <?php _e('guests', 'himalayanmart'); ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <!-- Cities -->
                        <div class="hm-filter-section">
                            <h4><?php _e('Destination', 'himalayanmart'); ?></h4>
                            <div class="hm-checkbox-list">
                                <?php foreach ($cities as $city) : ?>
                                    <label class="hm-checkbox">
                                        <input type="radio" name="city" value="<?php echo esc_attr($city->slug); ?>" <?php checked($selected_city, $city->slug); ?>>
                                        <span><?php echo esc_html($city->name); ?></span>
                                        <span class="hm-count">(<?php echo $city->count; ?>)</span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="hm-filter-actions">
                            <button type="submit" class="hm-btn-primary"><?php _e('Apply Filters', 'himalayanmart'); ?></button>
                            <a href="<?php echo esc_url(get_post_type_archive_link('homestay')); ?>" class="hm-btn-secondary"><?php _e('Clear All', 'himalayanmart'); ?></a>
                        </div>
                    </form>
                </div>
            </aside>
            <?php endif; ?>

            <!-- Main Content Grid -->
            <div class="hm-archive-content">
                
                <?php
                // Build query
                $paged = get_query_var('paged') ? get_query_var('paged') : 1;
                $args = array(
                    'post_type' => 'homestay',
                    'posts_per_page' => $per_page,
                    'paged' => $paged,
                );

                // Tax query
                $tax_query = array('relation' => 'AND');
                if ($selected_type) {
                    $tax_query[] = array('taxonomy' => 'homestay_type', 'field' => 'slug', 'terms' => $selected_type);
                }
                if ($selected_city) {
                    $tax_query[] = array('taxonomy' => 'homestay_city', 'field' => 'slug', 'terms' => $selected_city);
                }
                if (count($tax_query) > 1) {
                    $args['tax_query'] = $tax_query;
                }

                // Meta query
                $meta_query = array('relation' => 'AND');
                if ($min_price_filter) {
                    $meta_query[] = array('key' => '_homestay_price_per_night', 'value' => $min_price_filter, 'type' => 'NUMERIC', 'compare' => '>=');
                }
                if ($max_price_filter) {
                    $meta_query[] = array('key' => '_homestay_price_per_night', 'value' => $max_price_filter, 'type' => 'NUMERIC', 'compare' => '<=');
                }
                if ($guests) {
                    $meta_query[] = array('key' => '_homestay_max_guests', 'value' => $guests, 'type' => 'NUMERIC', 'compare' => '>=');
                }
                if ($bedrooms) {
                    $meta_query[] = array('key' => '_homestay_bedrooms', 'value' => $bedrooms, 'type' => 'NUMERIC', 'compare' => '>=');
                }
                if (count($meta_query) > 1) {
                    $args['meta_query'] = $meta_query;
                }

                $query = new WP_Query($args);
                ?>

                <?php
                // Description logic moved to top of file (Full Width Section)
                // Variables $desc_pos and $archive_desc_html are available globally in this file.
                ?>

                <!-- Results Header -->
                <div class="hm-results-header">
                    <p class="hm-results-count">
                        <?php printf(__('Found <strong>%d</strong> homestays', 'himalayanmart'), $query->found_posts); ?>
                        <?php if ($selected_city || $selected_type) : ?>
                            <span class="hm-active-filters">
                                <?php if ($selected_city) echo '<span class="hm-filter-tag">' . esc_html($selected_city) . '</span>'; ?>
                                <?php if ($selected_type) echo '<span class="hm-filter-tag">' . esc_html($selected_type) . '</span>'; ?>
                            </span>
                        <?php endif; ?>
                    </p>
                    <div class="hm-sort-options">
                        <label><?php _e('Sort by:', 'himalayanmart'); ?></label>
                        <select name="orderby" onchange="this.form.submit()">
                            <option value="date"><?php _e('Newest', 'himalayanmart'); ?></option>
                            <option value="price_low"><?php _e('Price: Low to High', 'himalayanmart'); ?></option>
                            <option value="price_high"><?php _e('Price: High to Low', 'himalayanmart'); ?></option>
                        </select>
                    </div>
                </div>

                <?php if ($query->have_posts()) : ?>
                    
                    <div class="hm-homestay-grid hm-card-style-<?php echo esc_attr($card_style); ?> hm-card-hover-<?php echo esc_attr($card_hover); ?>" style="--hm-columns: <?php echo esc_attr($columns); ?>">
                        <?php while ($query->have_posts()) : $query->the_post(); ?>
                            
                            <?php get_template_part('template-parts/homestay/card'); ?>

                        <?php endwhile; ?>
                    </div>

                    <!-- Pagination -->
                    <div class="hm-pagination">
                        <?php
                        echo paginate_links(array(
                            'total' => $query->max_num_pages,
                            'current' => $paged,
                            'prev_text' => '<span class="dashicons dashicons-arrow-left-alt2"></span> ' . __('Previous', 'himalayanmart'),
                            'next_text' => __('Next', 'himalayanmart') . ' <span class="dashicons dashicons-arrow-right-alt2"></span>',
                        ));
                        ?>
                    </div>
                
                <?php else : ?>
                    
                    <div class="hm-no-results">
                        <span class="dashicons dashicons-location-alt"></span>
                        <h2><?php _e('No homestays found', 'himalayanmart'); ?></h2>
                        <p><?php _e('Try adjusting your filters or search for a different destination.', 'himalayanmart'); ?></p>
                        <a href="<?php echo esc_url(get_post_type_archive_link('homestay')); ?>" class="hm-btn-primary">
                            <?php _e('View All Homestays', 'himalayanmart'); ?>
                        </a>
                    </div>

                <?php endif; wp_reset_postdata(); ?>

            </div>
        </div>
    </div>
    
    <?php 
    // Show Description if Position is Bottom (Full Width)
    if ($desc_pos === 'bottom' && !empty($archive_desc_html)) : ?>
        <section class="hm-fullwidth-description hm-desc-bottom" style="background-color: <?php echo esc_attr($desc_bg); ?>; padding: <?php echo esc_attr($desc_padding); ?>; border-top: 1px solid #eee; margin-top: 60px;">
            <div class="hm-container">
                <div class="hm-archive-description" style="max-width: 100%;">
                    <?php echo $archive_desc_html; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
