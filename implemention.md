✅ Goal

Create multiple screen/layout options for Header & Footer via Appearance → Customize:

Header Layouts (examples)

Header Layout 1: Classic logo left, menu center, icons right

Header Layout 2: Topbar + main header

Header Layout 3: Vertical categories menu (PressMart style)

Header Layout 4: Minimal (transparent header)

Header Layout 5: Mobile-first stacked header

Footer Layouts

Footer Layout 1: 4 columns + bottom bar

Footer Layout 2: 3 columns + newsletter

Footer Layout 3: Minimal footer

Footer Layout 4: Footer with badges/trust section

Footer Layout 5: Footer with big CTA

✅ Best Architecture (Recommended)

Do not hardcode header/footer HTML in Customizer.
Instead:

✅ Store only the selected layout ID in Customizer option
✅ Render selected layout from template parts

✅ Implementation (Theme Side)
1) Create template layout files
Header templates
/template-parts/header/header-layout-1.php
/template-parts/header/header-layout-2.php
/template-parts/header/header-layout-3.php
/template-parts/header/header-layout-4.php
/template-parts/header/header-layout-5.php

Footer templates
/template-parts/footer/footer-layout-1.php
/template-parts/footer/footer-layout-2.php
/template-parts/footer/footer-layout-3.php
/template-parts/footer/footer-layout-4.php
/template-parts/footer/footer-layout-5.php

2) Add Customizer settings (Header/Footer selection)

✅ File: inc/customizer/header-footer.php

<?php
if (!defined('ABSPATH')) exit;

function himalayanmart_customizer_header_footer($wp_customize) {

    // SECTION
    $wp_customize->add_section('himalayanmart_header_footer', array(
        'title'       => __('Header & Footer Layout', 'himalayanmart'),
        'priority'    => 30,
        'description' => __('Choose different header/footer layouts.', 'himalayanmart'),
    ));

    // HEADER LAYOUT
    $wp_customize->add_setting('himalayanmart_header_layout', array(
        'default'           => 'layout-1',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('himalayanmart_header_layout', array(
        'type'    => 'select',
        'section' => 'himalayanmart_header_footer',
        'label'   => __('Header Layout', 'himalayanmart'),
        'choices' => array(
            'layout-1' => __('Header Layout 1 (Classic)', 'himalayanmart'),
            'layout-2' => __('Header Layout 2 (Topbar + Main)', 'himalayanmart'),
            'layout-3' => __('Header Layout 3 (Categories Vertical)', 'himalayanmart'),
            'layout-4' => __('Header Layout 4 (Transparent)', 'himalayanmart'),
            'layout-5' => __('Header Layout 5 (Minimal)', 'himalayanmart'),
        ),
    ));

    // FOOTER LAYOUT
    $wp_customize->add_setting('himalayanmart_footer_layout', array(
        'default'           => 'layout-1',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('himalayanmart_footer_layout', array(
        'type'    => 'select',
        'section' => 'himalayanmart_header_footer',
        'label'   => __('Footer Layout', 'himalayanmart'),
        'choices' => array(
            'layout-1' => __('Footer Layout 1 (4 Columns)', 'himalayanmart'),
            'layout-2' => __('Footer Layout 2 (Newsletter)', 'himalayanmart'),
            'layout-3' => __('Footer Layout 3 (Minimal)', 'himalayanmart'),
            'layout-4' => __('Footer Layout 4 (Trust Badges)', 'himalayanmart'),
            'layout-5' => __('Footer Layout 5 (CTA Footer)', 'himalayanmart'),
        ),
    ));
}
add_action('customize_register', 'himalayanmart_customizer_header_footer');


✅ Include this file from functions.php:

require_once get_template_directory() . '/inc/customizer/header-footer.php';

3) Render Selected Layout in header.php / footer.php
header.php
<?php
$layout = get_theme_mod('himalayanmart_header_layout', 'layout-1');

get_template_part('template-parts/header/header', $layout);

footer.php
<?php
$layout = get_theme_mod('himalayanmart_footer_layout', 'layout-1');

get_template_part('template-parts/footer/footer', $layout);

✅ OPTIONAL BUT IMPORTANT: Add Layout Preview Images (Customizer UI)

This will make your theme feel premium.

Instead of a dropdown, we’ll use radio-image control like modern themes.

That requires either:

custom control class OR

Kirki framework (optional)

If you want, I can generate the radio-image customizer control too.

✅ Pro Feature (Recommended): Per-page Header/Footer override

This is what Astra Pro does (assign different layout for shop/homepage/etc.)

Implementation approach:

Add metabox on pages/products:

“Header Layout Override”

“Footer Layout Override”

if set, it overrides customizer option

Example:

$page_layout = get_post_meta(get_the_ID(), '_hm_header_layout', true);

$layout = $page_layout ? $page_layout : get_theme_mod('himalayanmart_header_layout', 'layout-1');

✅ Layout Suggestions (What layouts should we build)
Header Layout Designs
Layout 1: Classic Marketplace ✅

Logo left

Search center

Icons right (Account/Wishlist/Cart)

Mega menu below

Layout 2: Topbar + Main ✅

Topbar: phone/email, language, currency

Main header: logo + nav + cart

Layout 3: Categories Vertical ✅

Left vertical categories button (Woo categories)

Center search

Right icons

Layout 4: Transparent Hero header ✅

Transparent header for homepage hero section

Sticky header on scroll

Layout 5: Minimal ✅

Logo + hamburger + cart only

Footer Layout Designs
Layout 1: 4 Columns

About + Menu + Support + Newsletter

Bottom bar with copyright/payment icons

Layout 2: Newsletter Footer

Big newsletter banner + 3 columns

Layout 3: Minimal Footer

Only logo + links + social + copyright

Layout 4: Trust Footer

trust badges: “Verified Homestays”, “Secure Payments”, etc.

Layout 5: CTA Footer

CTA strip: “Start Booking Homestays”

Then footer columns

Great ✅ continuing now with **actual header/footer layout code + premium Customizer UI (radio-image preview) + per-page override**.

I’ll keep it **production-ready** and scalable.

---

# ✅ Phase (Continue): Header/Footer Multi Layout System

## 4) Add Premium Customizer Control: Radio Image Layout Picker

Instead of dropdown, we’ll show **layout thumbnails** (like Astra/OceanWP).

### ✅ Files to add

```
inc/customizer/class-radio-image-control.php
inc/customizer/header-footer.php
assets/img/customizer/
  header-1.png
  header-2.png
  header-3.png
  header-4.png
  header-5.png
  footer-1.png
  footer-2.png
  footer-3.png
  footer-4.png
  footer-5.png
```

---

## 4.1) Customizer control class

✅ `inc/customizer/class-radio-image-control.php`

```php
<?php
if (!defined('ABSPATH')) exit;

/**
 * Radio Image Customizer Control
 */
if (class_exists('WP_Customize_Control')) {

	class HimalayanMart_Radio_Image_Control extends WP_Customize_Control {

		public $type = 'himalayanmart-radio-image';

		public function enqueue() {
			wp_enqueue_style(
				'himalayanmart-customizer-controls',
				get_template_directory_uri() . '/assets/css/customizer-controls.css',
				array(),
				'1.0.0'
			);
		}

		public function render_content() {
			if (empty($this->choices)) {
				return;
			}

			?>
			<?php if (!empty($this->label)) : ?>
				<span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
			<?php endif; ?>

			<?php if (!empty($this->description)) : ?>
				<span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
			<?php endif; ?>

			<div class="hm-radio-image-control">
				<?php foreach ($this->choices as $value => $choice) : ?>
					<label class="hm-radio-image-item">
						<input
							type="radio"
							value="<?php echo esc_attr($value); ?>"
							name="<?php echo esc_attr($this->id); ?>"
							<?php $this->link(); ?>
							<?php checked($this->value(), $value); ?>
						/>
						<img src="<?php echo esc_url($choice['image']); ?>" alt="<?php echo esc_attr($choice['label']); ?>" />
						<span class="hm-radio-image-label"><?php echo esc_html($choice['label']); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
			<?php
		}
	}
}
```

✅ Add CSS file for control UI:

`assets/css/customizer-controls.css`

```css
.hm-radio-image-control {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 10px;
  margin-top: 10px;
}

.hm-radio-image-item {
  display: block;
  border: 1px solid rgba(0,0,0,.12);
  border-radius: 10px;
  overflow: hidden;
  cursor: pointer;
  padding: 8px;
  background: #fff;
}

.hm-radio-image-item input { display: none; }

.hm-radio-image-item img {
  width: 100%;
  height: auto;
  display: block;
  border-radius: 8px;
  border: 1px solid rgba(0,0,0,.06);
}

.hm-radio-image-label {
  display: block;
  font-weight: 600;
  margin-top: 6px;
  font-size: 12px;
  color: #111;
  text-align: center;
}

.hm-radio-image-item input:checked + img {
  outline: 3px solid #2271b1;
  outline-offset: 1px;
}
```

---

## 4.2) Update Customizer file to use radio-image

✅ `inc/customizer/header-footer.php` (updated)

```php
<?php
if (!defined('ABSPATH')) exit;

function himalayanmart_customizer_header_footer($wp_customize) {

	require_once get_template_directory() . '/inc/customizer/class-radio-image-control.php';

	$wp_customize->add_section('himalayanmart_header_footer', array(
		'title'       => __('Header & Footer Layout', 'himalayanmart'),
		'priority'    => 30,
		'description' => __('Choose different header and footer layouts.', 'himalayanmart'),
	));

	// Header Layout Setting
	$wp_customize->add_setting('himalayanmart_header_layout', array(
		'default'           => 'layout-1',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	));

	// Footer Layout Setting
	$wp_customize->add_setting('himalayanmart_footer_layout', array(
		'default'           => 'layout-1',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	));

	$img_base = get_template_directory_uri() . '/assets/img/customizer/';

	$wp_customize->add_control(new HimalayanMart_Radio_Image_Control(
		$wp_customize,
		'himalayanmart_header_layout',
		array(
			'label'       => __('Header Layout', 'himalayanmart'),
			'section'     => 'himalayanmart_header_footer',
			'description' => __('Choose a header design preset.', 'himalayanmart'),
			'choices'     => array(
				'layout-1' => array('label' => 'Layout 1', 'image' => $img_base . 'header-1.png'),
				'layout-2' => array('label' => 'Layout 2', 'image' => $img_base . 'header-2.png'),
				'layout-3' => array('label' => 'Layout 3', 'image' => $img_base . 'header-3.png'),
				'layout-4' => array('label' => 'Layout 4', 'image' => $img_base . 'header-4.png'),
				'layout-5' => array('label' => 'Layout 5', 'image' => $img_base . 'header-5.png'),
			),
		)
	));

	$wp_customize->add_control(new HimalayanMart_Radio_Image_Control(
		$wp_customize,
		'himalayanmart_footer_layout',
		array(
			'label'       => __('Footer Layout', 'himalayanmart'),
			'section'     => 'himalayanmart_header_footer',
			'description' => __('Choose a footer design preset.', 'himalayanmart'),
			'choices'     => array(
				'layout-1' => array('label' => 'Layout 1', 'image' => $img_base . 'footer-1.png'),
				'layout-2' => array('label' => 'Layout 2', 'image' => $img_base . 'footer-2.png'),
				'layout-3' => array('label' => 'Layout 3', 'image' => $img_base . 'footer-3.png'),
				'layout-4' => array('label' => 'Layout 4', 'image' => $img_base . 'footer-4.png'),
				'layout-5' => array('label' => 'Layout 5', 'image' => $img_base . 'footer-5.png'),
			),
		)
	));
}
add_action('customize_register', 'himalayanmart_customizer_header_footer');
```

✅ include in `functions.php`:

```php
require_once get_template_directory() . '/inc/customizer/header-footer.php';
```

---

# ✅ 5) Render Layouts (Header/Footer)

### header.php

```php
<?php
$layout = get_theme_mod('himalayanmart_header_layout', 'layout-1');
get_template_part('template-parts/header/header', $layout);
```

### footer.php

```php
<?php
$layout = get_theme_mod('himalayanmart_footer_layout', 'layout-1');
get_template_part('template-parts/footer/footer', $layout);
```

---

# ✅ 6) Build Header Layout Templates (5 options)

## 6.1) Layout 1: Classic marketplace (logo / nav / icons)

✅ `template-parts/header/header-layout-1.php`

```php
<?php if (!defined('ABSPATH')) exit; ?>
<header class="hm-header hm-header--layout-1">
	<div class="hm-header__inner">
		<div class="hm-header__left">
			<?php the_custom_logo(); ?>
		</div>

		<nav class="hm-header__nav" aria-label="<?php esc_attr_e('Primary Menu', 'himalayanmart'); ?>">
			<?php
			wp_nav_menu(array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'hm-menu hm-menu--primary',
				'fallback_cb'    => false,
			));
			?>
		</nav>

		<div class="hm-header__right">
			<?php get_template_part('template-parts/header/parts/icons'); ?>
		</div>
	</div>
</header>
```

---

## 6.2) Layout 2: Topbar + Main header

✅ `template-parts/header/header-layout-2.php`

```php
<?php if (!defined('ABSPATH')) exit; ?>
<header class="hm-header hm-header--layout-2">

	<div class="hm-topbar">
		<div class="hm-topbar__inner">
			<div class="hm-topbar__left">
				<span><?php echo esc_html(get_theme_mod('himalayanmart_phone', '+91 98765 43210')); ?></span>
				<span><?php echo esc_html(get_theme_mod('himalayanmart_email', 'support@example.com')); ?></span>
			</div>
			<div class="hm-topbar__right">
				<!-- later: language/currency switcher -->
				<a href="<?php echo esc_url(wp_login_url()); ?>"><?php esc_html_e('Login', 'himalayanmart'); ?></a>
			</div>
		</div>
	</div>

	<div class="hm-header__main">
		<div class="hm-header__inner">
			<div class="hm-header__left"><?php the_custom_logo(); ?></div>
			<div class="hm-header__center">
				<?php get_search_form(); ?>
			</div>
			<div class="hm-header__right">
				<?php get_template_part('template-parts/header/parts/icons'); ?>
			</div>
		</div>

		<nav class="hm-header__nav" aria-label="<?php esc_attr_e('Primary Menu', 'himalayanmart'); ?>">
			<?php
			wp_nav_menu(array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'hm-menu hm-menu--primary',
			));
			?>
		</nav>
	</div>
</header>
```

---

## 6.3) Layout 3: Categories vertical menu + search + icons

✅ `template-parts/header/header-layout-3.php`

```php
<?php if (!defined('ABSPATH')) exit; ?>
<header class="hm-header hm-header--layout-3">
	<div class="hm-header__inner">

		<div class="hm-header__left">
			<?php the_custom_logo(); ?>
		</div>

		<div class="hm-header__center">
			<button class="hm-categories-btn" type="button" aria-label="<?php esc_attr_e('Browse Categories', 'himalayanmart'); ?>">
				☰ <?php esc_html_e('Categories', 'himalayanmart'); ?>
			</button>

			<div class="hm-header__search">
				<?php get_search_form(); ?>
			</div>
		</div>

		<div class="hm-header__right">
			<?php get_template_part('template-parts/header/parts/icons'); ?>
		</div>
	</div>
</header>
```

---

## 6.4) Layout 4: Transparent header (homepage hero)

✅ `template-parts/header/header-layout-4.php`

```php
<?php if (!defined('ABSPATH')) exit; ?>
<header class="hm-header hm-header--layout-4 hm-header--transparent">
	<div class="hm-header__inner">
		<div class="hm-header__left"><?php the_custom_logo(); ?></div>

		<nav class="hm-header__nav" aria-label="<?php esc_attr_e('Primary Menu', 'himalayanmart'); ?>">
			<?php
			wp_nav_menu(array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'hm-menu hm-menu--primary',
			));
			?>
		</nav>

		<div class="hm-header__right">
			<?php get_template_part('template-parts/header/parts/icons'); ?>
		</div>
	</div>
</header>
```

---

## 6.5) Layout 5: Minimal header (mobile-first)

✅ `template-parts/header/header-layout-5.php`

```php
<?php if (!defined('ABSPATH')) exit; ?>
<header class="hm-header hm-header--layout-5">
	<div class="hm-header__inner">
		<button class="hm-burger" type="button" aria-label="<?php esc_attr_e('Open Menu', 'himalayanmart'); ?>">☰</button>
		<div class="hm-header__logo"><?php the_custom_logo(); ?></div>
		<div class="hm-header__right">
			<?php get_template_part('template-parts/header/parts/icons'); ?>
		</div>
	</div>
</header>
```

---

# ✅ 7) Header Icons partial (Account / Cart)

✅ `template-parts/header/parts/icons.php`

```php
<?php if (!defined('ABSPATH')) exit; ?>

<div class="hm-header-icons">
	<a class="hm-icon" href="<?php echo esc_url(wp_login_url()); ?>" aria-label="<?php esc_attr_e('Account', 'himalayanmart'); ?>">👤</a>

	<?php if (class_exists('WooCommerce')) : ?>
		<a class="hm-icon hm-icon--cart" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="<?php esc_attr_e('Cart', 'himalayanmart'); ?>">
			🛒
			<span class="hm-cart-count">
				<?php echo esc_html(WC()->cart ? WC()->cart->get_cart_contents_count() : 0); ?>
			</span>
		</a>
	<?php endif; ?>
</div>
```

---

# ✅ 8) Footer Layout Templates (5 options)

## 8.1) Footer Layout 1 (4 columns + bottom bar)

✅ `template-parts/footer/footer-layout-1.php`

```php
<?php if (!defined('ABSPATH')) exit; ?>
<footer class="hm-footer hm-footer--layout-1">
	<div class="hm-footer__widgets">
		<div class="hm-footer__grid">
			<?php if (is_active_sidebar('footer-1')) dynamic_sidebar('footer-1'); ?>
			<?php if (is_active_sidebar('footer-2')) dynamic_sidebar('footer-2'); ?>
			<?php if (is_active_sidebar('footer-3')) dynamic_sidebar('footer-3'); ?>
			<?php if (is_active_sidebar('footer-4')) dynamic_sidebar('footer-4'); ?>
		</div>
	</div>

	<div class="hm-footer__bottom">
		<p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?></p>
	</div>
</footer>
```

---

## 8.2) Footer Layout 2 (Newsletter CTA + widgets)

✅ `template-parts/footer/footer-layout-2.php`

```php
<?php if (!defined('ABSPATH')) exit; ?>
<footer class="hm-footer hm-footer--layout-2">
	<div class="hm-footer-cta">
		<h3><?php esc_html_e('Get offers & mountain updates', 'himalayanmart'); ?></h3>
		<form class="hm-footer-newsletter" method="post">
			<input type="email" placeholder="Email address" required />
			<button type="submit"><?php esc_html_e('Subscribe', 'himalayanmart'); ?></button>
		</form>
	</div>

	<div class="hm-footer__widgets">
		<div class="hm-footer__grid">
			<?php if (is_active_sidebar('footer-1')) dynamic_sidebar('footer-1'); ?>
			<?php if (is_active_sidebar('footer-2')) dynamic_sidebar('footer-2'); ?>
			<?php if (is_active_sidebar('footer-3')) dynamic_sidebar('footer-3'); ?>
		</div>
	</div>

	<div class="hm-footer__bottom">
		<p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?></p>
	</div>
</footer>
```

---

## 8.3) Footer Layout 3 (minimal)

✅ `template-parts/footer/footer-layout-3.php`

```php
<?php if (!defined('ABSPATH')) exit; ?>
<footer class="hm-footer hm-footer--layout-3">
	<div class="hm-footer__minimal">
		<div class="hm-footer__logo"><?php the_custom_logo(); ?></div>

		<nav class="hm-footer__nav" aria-label="<?php esc_attr_e('Footer Menu', 'himalayanmart'); ?>">
			<?php
			wp_nav_menu(array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'hm-menu hm-menu--footer',
				'fallback_cb'    => false,
			));
			?>
		</nav>

		<p class="hm-footer__copyright">
			&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>
		</p>
	</div>
</footer>
```

---

## 8.4) Footer Layout 4 (trust badges)

✅ `template-parts/footer/footer-layout-4.php`

```php
<?php if (!defined('ABSPATH')) exit; ?>
<footer class="hm-footer hm-footer--layout-4">

	<div class="hm-trust-bar">
		<div class="hm-trust-item">✅ <?php esc_html_e('Verified Homestays', 'himalayanmart'); ?></div>
		<div class="hm-trust-item">🔒 <?php esc_html_e('Secure Payments', 'himalayanmart'); ?></div>
		<div class="hm-trust-item">🚚 <?php esc_html_e('Fast Delivery', 'himalayanmart'); ?></div>
	</div>

	<div class="hm-footer__widgets">
		<div class="hm-footer__grid">
			<?php if (is_active_sidebar('footer-1')) dynamic_sidebar('footer-1'); ?>
			<?php if (is_active_sidebar('footer-2')) dynamic_sidebar('footer-2'); ?>
			<?php if (is_active_sidebar('footer-3')) dynamic_sidebar('footer-3'); ?>
			<?php if (is_active_sidebar('footer-4')) dynamic_sidebar('footer-4'); ?>
		</div>
	</div>

	<div class="hm-footer__bottom">
		<p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?></p>
	</div>
</footer>
```

---

## 8.5) Footer Layout 5 (big CTA)

✅ `template-parts/footer/footer-layout-5.php`

```php
<?php if (!defined('ABSPATH')) exit; ?>
<footer class="hm-footer hm-footer--layout-5">

	<div class="hm-footer-bigcta">
		<h2><?php esc_html_e('Book a homestay this weekend', 'himalayanmart'); ?></h2>
		<p><?php esc_html_e('Verified hosts, clean rooms, local food & amazing views.', 'himalayanmart'); ?></p>
		<a class="hm-btn" href="<?php echo esc_url(home_url('/homestays')); ?>">
			<?php esc_html_e('Explore Homestays', 'himalayanmart'); ?>
		</a>
	</div>

	<div class="hm-footer__bottom">
		<p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?></p>
	</div>
</footer>
```

---

# ✅ 9) Register Footer Sidebars (widgets)

Add in `inc/setup.php`:

```php
function himalayanmart_register_sidebars() {

	$footers = array(
		'footer-1' => __('Footer Column 1', 'himalayanmart'),
		'footer-2' => __('Footer Column 2', 'himalayanmart'),
		'footer-3' => __('Footer Column 3', 'himalayanmart'),
		'footer-4' => __('Footer Column 4', 'himalayanmart'),
	);

	foreach ($footers as $id => $name) {
		register_sidebar(array(
			'name'          => $name,
			'id'            => $id,
			'before_widget' => '<div class="hm-widget %2$s" id="%1$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="hm-widget-title">',
			'after_title'   => '</h3>',
		));
	}
}
add_action('widgets_init', 'himalayanmart_register_sidebars');
```

---

# ✅ 10) Per-Page Override (Header/Footer Layout Override)

This is premium feature and very useful:

* Home page uses transparent header
* Shop uses topbar header
* Homestay pages use layout-3 categories search header

### Add Meta box

✅ File: `inc/metaboxes/header-footer-override.php`

```php
<?php
if (!defined('ABSPATH')) exit;

function himalayanmart_add_header_footer_override_metabox() {
	add_meta_box(
		'hm_header_footer_override',
		__('Header/Footer Layout Override', 'himalayanmart'),
		'himalayanmart_render_header_footer_override_metabox',
		array('page', 'post', 'product', 'homestay'),
		'side',
		'default'
	);
}
add_action('add_meta_boxes', 'himalayanmart_add_header_footer_override_metabox');

function himalayanmart_render_header_footer_override_metabox($post) {

	wp_nonce_field('himalayanmart_save_hf_override', 'himalayanmart_hf_override_nonce');

	$header = get_post_meta($post->ID, '_hm_header_layout_override', true);
	$footer = get_post_meta($post->ID, '_hm_footer_layout_override', true);

	$layouts = array(
		''         => __('Default (Customizer)', 'himalayanmart'),
		'layout-1' => __('Layout 1', 'himalayanmart'),
		'layout-2' => __('Layout 2', 'himalayanmart'),
		'layout-3' => __('Layout 3', 'himalayanmart'),
		'layout-4' => __('Layout 4', 'himalayanmart'),
		'layout-5' => __('Layout 5', 'himalayanmart'),
	);

	?>
	<p>
		<label for="hm_header_layout_override"><strong><?php esc_html_e('Header Layout', 'himalayanmart'); ?></strong></label>
		<select name="hm_header_layout_override" id="hm_header_layout_override" style="width:100%;">
			<?php foreach ($layouts as $value => $label) : ?>
				<option value="<?php echo esc_attr($value); ?>" <?php selected($header, $value); ?>>
					<?php echo esc_html($label); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>

	<p>
		<label for="hm_footer_layout_override"><strong><?php esc_html_e('Footer Layout', 'himalayanmart'); ?></strong></label>
		<select name="hm_footer_layout_override" id="hm_footer_layout_override" style="width:100%;">
			<?php foreach ($layouts as $value => $label) : ?>
				<option value="<?php echo esc_attr($value); ?>" <?php selected($footer, $value); ?>>
					<?php echo esc_html($label); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

function himalayanmart_save_header_footer_override($post_id) {

	if (!isset($_POST['himalayanmart_hf_override_nonce']) ||
		!wp_verify_nonce($_POST['himalayanmart_hf_override_nonce'], 'himalayanmart_save_hf_override')) {
		return;
	}

	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

	if (!current_user_can('edit_post', $post_id)) return;

	$header = isset($_POST['hm_header_layout_override']) ? sanitize_text_field($_POST['hm_header_layout_override']) : '';
	$footer = isset($_POST['hm_footer_layout_override']) ? sanitize_text_field($_POST['hm_footer_layout_override']) : '';

	update_post_meta($post_id, '_hm_header_layout_override', $header);
	update_post_meta($post_id, '_hm_footer_layout_override', $footer);
}
add_action('save_post', 'himalayanmart_save_header_footer_override');
```

✅ Include in `functions.php`:

```php
require_once get_template_directory() . '/inc/metaboxes/header-footer-override.php';
```

---

## Apply override in header.php/footer.php

### header.php

```php
<?php
$layout = get_theme_mod('himalayanmart_header_layout', 'layout-1');

if (is_singular()) {
	$override = get_post_meta(get_the_ID(), '_hm_header_layout_override', true);
	if (!empty($override)) {
		$layout = $override;
	}
}

get_template_part('template-parts/header/header', $layout);
```

### footer.php

```php
<?php
$layout = get_theme_mod('himalayanmart_footer_layout', 'layout-1');

if (is_singular()) {
	$override = get_post_meta(get_the_ID(), '_hm_footer_layout_override', true);
	if (!empty($override)) {
		$layout = $override;
	}
}

get_template_part('template-parts/footer/footer', $layout);
```

---

# ✅ Next continuation

If you say continue again, I will generate:

✅ `assets/css/header-footer.css` full layout styling
✅ sticky header + mobile menu JS
✅ Off-canvas menu (like PressMart)
✅ Elementor Header/Footer Builder compatibility (optional)

Just say: **continue**
Perfect ✅ Continuing now with the **CSS + JS** part to make all 5 header/footer layouts **work professionally** (sticky header, mobile off-canvas menu, categories dropdown, cart count update).

---

# ✅ 11) Add Header/Footer Styles (Production Ready)

## 11.1 Create CSS files

Add:

```
assets/css/header-footer.css
assets/css/menu-offcanvas.css
```

And enqueue them in `inc/enqueue.php`:

```php
wp_enqueue_style(
    'himalayanmart-header-footer',
    get_template_directory_uri() . '/assets/css/header-footer.css',
    array(),
    '1.0.0'
);

wp_enqueue_style(
    'himalayanmart-menu-offcanvas',
    get_template_directory_uri() . '/assets/css/menu-offcanvas.css',
    array(),
    '1.0.0'
);
```

---

## ✅ 11.2 `assets/css/header-footer.css`

```css
/* ==========================================================
   Himalayan Mart - Header/Footer Layout System
   ========================================================== */

:root {
  --hm-bg: #0b1220;
  --hm-card: rgba(255,255,255,0.06);
  --hm-border: rgba(255,255,255,0.12);
  --hm-text: rgba(255,255,255,0.92);
  --hm-muted: rgba(255,255,255,0.66);
  --hm-accent: #6ae3ff;
}

/* Basic reset for header/footer blocks */
.hm-header, .hm-footer {
  width: 100%;
}

/* HEADER common */
.hm-header__inner,
.hm-topbar__inner,
.hm-header__main {
  max-width: 1200px;
  margin: 0 auto;
  padding: 14px 16px;
  display: flex;
  align-items: center;
  gap: 14px;
}

.hm-header__left { flex: 0 0 auto; }
.hm-header__center { flex: 1 1 auto; }
.hm-header__right { flex: 0 0 auto; }

/* Logo */
.hm-header .custom-logo {
  height: 44px;
  width: auto;
}

/* Menus */
.hm-menu {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  gap: 16px;
  align-items: center;
}

.hm-menu a {
  text-decoration: none;
  font-weight: 600;
  font-size: 14px;
  color: #0b1220;
}

/* When header is dark */
.hm-header--layout-4 .hm-menu a,
.hm-header--layout-2 .hm-topbar a {
  color: var(--hm-text);
}

/* Icons */
.hm-header-icons {
  display: flex;
  gap: 10px;
  align-items: center;
}

.hm-icon {
  position: relative;
  display: inline-flex;
  width: 42px;
  height: 42px;
  justify-content: center;
  align-items: center;
  border-radius: 12px;
  text-decoration: none;
  border: 1px solid rgba(0,0,0,.08);
  background: #fff;
  font-size: 18px;
}

.hm-header--layout-4 .hm-icon {
  background: var(--hm-card);
  border: 1px solid var(--hm-border);
  color: var(--hm-text);
}

.hm-cart-count {
  position: absolute;
  top: -6px;
  right: -6px;
  min-width: 18px;
  height: 18px;
  padding: 0 5px;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 800;
  line-height: 18px;
  text-align: center;
  background: var(--hm-accent);
  color: #0b1220;
}

/* ===============================
   Layout Specific
   =============================== */

/* Layout 1 (Classic) */
.hm-header--layout-1 {
  background: #fff;
  border-bottom: 1px solid rgba(0,0,0,.08);
}

/* Layout 2 (Topbar) */
.hm-header--layout-2 {
  background: var(--hm-bg);
  color: var(--hm-text);
}
.hm-header--layout-2 .hm-topbar {
  background: rgba(255,255,255,0.03);
  border-bottom: 1px solid rgba(255,255,255,0.08);
}
.hm-header--layout-2 .hm-topbar__left span {
  font-size: 13px;
  color: var(--hm-muted);
  margin-right: 12px;
}
.hm-header--layout-2 .hm-header__center form {
  display: flex;
}
.hm-header--layout-2 input[type="search"] {
  width: 100%;
  padding: 12px 14px;
  border-radius: 14px;
  border: 1px solid rgba(255,255,255,0.12);
  background: rgba(255,255,255,0.06);
  color: var(--hm-text);
  outline: none;
}
.hm-header--layout-2 .hm-header__nav {
  border-top: 1px solid rgba(255,255,255,0.08);
  padding: 10px 0;
}

/* Layout 3 (Categories + Search) */
.hm-header--layout-3 {
  background: #fff;
  border-bottom: 1px solid rgba(0,0,0,.08);
}
.hm-categories-btn {
  border: 1px solid rgba(0,0,0,.12);
  border-radius: 14px;
  padding: 10px 14px;
  font-weight: 700;
  cursor: pointer;
  background: #f6f7fb;
}
.hm-header__search form {
  display: flex;
  width: 100%;
}
.hm-header__search input[type="search"] {
  width: 100%;
  padding: 10px 14px;
  border-radius: 14px;
  border: 1px solid rgba(0,0,0,.12);
  outline: none;
}

/* Layout 4 (Transparent) */
.hm-header--transparent {
  position: absolute;
  top: 0;
  left: 0;
  z-index: 99;
  background: transparent;
}
.hm-header--transparent .hm-header__inner {
  padding-top: 18px;
}
.hm-header--transparent .hm-menu a {
  color: var(--hm-text);
}
.hm-header--transparent .custom-logo {
  filter: brightness(1.2);
}

/* Sticky header class */
.hm-header.is-sticky {
  position: fixed;
  top: 0;
  left: 0;
  background: rgba(11, 18, 32, 0.92);
  backdrop-filter: blur(14px);
  border-bottom: 1px solid rgba(255,255,255,0.10);
  width: 100%;
  z-index: 999;
}
.hm-header.is-sticky .hm-menu a,
.hm-header.is-sticky .hm-icon {
  color: var(--hm-text);
}
.hm-header.is-sticky .hm-icon {
  background: rgba(255,255,255,0.07);
  border: 1px solid rgba(255,255,255,0.10);
}

/* Layout 5 (Minimal) */
.hm-header--layout-5 {
  background: #fff;
  border-bottom: 1px solid rgba(0,0,0,.08);
}
.hm-burger {
  width: 44px;
  height: 44px;
  border-radius: 14px;
  border: 1px solid rgba(0,0,0,.12);
  cursor: pointer;
  background: #fff;
  font-size: 18px;
}

/* ===============================
   Footer Layouts
   =============================== */

.hm-footer {
  margin-top: 40px;
  background: #0b1220;
  color: var(--hm-text);
}

.hm-footer__widgets {
  padding: 40px 16px;
}

.hm-footer__grid {
  max-width: 1200px;
  margin: 0 auto;
  display: grid;
  gap: 18px;
}

.hm-footer__bottom {
  border-top: 1px solid rgba(255,255,255,0.08);
  padding: 16px;
  text-align: center;
  font-size: 13px;
  color: var(--hm-muted);
}

.hm-footer--layout-1 .hm-footer__grid {
  grid-template-columns: repeat(4, minmax(0, 1fr));
}

.hm-footer--layout-2 .hm-footer__grid {
  grid-template-columns: repeat(3, minmax(0, 1fr));
}
.hm-footer-cta {
  padding: 34px 16px;
  max-width: 1200px;
  margin: 0 auto;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}
.hm-footer-newsletter {
  display: flex;
  gap: 10px;
  margin-top: 10px;
}
.hm-footer-newsletter input {
  flex: 1;
  border-radius: 14px;
  border: 1px solid rgba(255,255,255,0.12);
  background: rgba(255,255,255,0.06);
  padding: 12px 14px;
  color: var(--hm-text);
}
.hm-footer-newsletter button {
  border-radius: 14px;
  padding: 12px 18px;
  border: 1px solid rgba(255,255,255,0.14);
  background: var(--hm-accent);
  font-weight: 800;
  cursor: pointer;
}

.hm-footer--layout-3 .hm-footer__minimal {
  max-width: 1200px;
  margin: 0 auto;
  padding: 28px 16px;
  display: grid;
  gap: 16px;
  justify-items: center;
  text-align: center;
}

.hm-footer--layout-4 .hm-trust-bar {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px;
  max-width: 1200px;
  margin: 0 auto;
  padding: 18px 16px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}
.hm-trust-item {
  border-radius: 16px;
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.12);
  padding: 12px 14px;
  font-weight: 700;
  color: var(--hm-text);
}

.hm-footer--layout-5 .hm-footer-bigcta {
  max-width: 1200px;
  margin: 0 auto;
  padding: 48px 16px;
  text-align: center;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}
.hm-footer--layout-5 .hm-btn {
  display: inline-block;
  margin-top: 14px;
  padding: 12px 18px;
  border-radius: 18px;
  background: var(--hm-accent);
  color: #0b1220;
  text-decoration: none;
  font-weight: 900;
}

/* ===============================
   Responsive
   =============================== */
@media (max-width: 991px) {
  .hm-header__nav { display: none; } /* will use offcanvas menu */
  .hm-footer--layout-1 .hm-footer__grid,
  .hm-footer--layout-2 .hm-footer__grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .hm-footer--layout-4 .hm-trust-bar {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 560px) {
  .hm-footer--layout-1 .hm-footer__grid,
  .hm-footer--layout-2 .hm-footer__grid {
    grid-template-columns: 1fr;
  }
}
```

---

# ✅ 12) Mobile Off-Canvas Menu (All layouts)

This is **mandatory** because layouts hide nav under 991px.

## 12.1 Create template part: offcanvas markup

✅ `template-parts/header/parts/offcanvas-menu.php`

```php
<?php if (!defined('ABSPATH')) exit; ?>

<div class="hm-offcanvas" id="hmOffcanvas" aria-hidden="true">
    <div class="hm-offcanvas__backdrop" data-hm-close></div>

    <div class="hm-offcanvas__panel" role="dialog" aria-modal="true">
        <div class="hm-offcanvas__header">
            <strong><?php esc_html_e('Menu', 'himalayanmart'); ?></strong>
            <button type="button" class="hm-offcanvas__close" data-hm-close aria-label="<?php esc_attr_e('Close', 'himalayanmart'); ?>">✕</button>
        </div>

        <div class="hm-offcanvas__body">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'hm-mobile-menu',
                'fallback_cb'    => false,
            ));
            ?>
        </div>
    </div>
</div>
```

### Include it inside ALL header layouts

At the bottom of each `header-layout-*.php`, add:

```php
<?php get_template_part('template-parts/header/parts/offcanvas-menu'); ?>
```

---

## 12.2 CSS for offcanvas

✅ `assets/css/menu-offcanvas.css`

```css
.hm-offcanvas {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: none;
}

.hm-offcanvas.is-open { display: block; }

.hm-offcanvas__backdrop {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,.55);
}

.hm-offcanvas__panel {
  position: absolute;
  top: 0;
  left: 0;
  width: min(92vw, 360px);
  height: 100%;
  background: #0b1220;
  color: rgba(255,255,255,.92);
  border-right: 1px solid rgba(255,255,255,.10);
  box-shadow: 0 20px 60px rgba(0,0,0,.55);
  display: flex;
  flex-direction: column;
}

.hm-offcanvas__header {
  padding: 16px;
  border-bottom: 1px solid rgba(255,255,255,.10);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.hm-offcanvas__close {
  width: 42px;
  height: 42px;
  border-radius: 14px;
  border: 1px solid rgba(255,255,255,.12);
  background: rgba(255,255,255,.06);
  color: rgba(255,255,255,.92);
  cursor: pointer;
}

.hm-offcanvas__body { padding: 16px; overflow: auto; }

.hm-mobile-menu {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  gap: 8px;
}

.hm-mobile-menu li a {
  display: flex;
  padding: 12px 12px;
  border-radius: 14px;
  text-decoration: none;
  font-weight: 700;
  color: rgba(255,255,255,.92);
  background: rgba(255,255,255,.06);
  border: 1px solid rgba(255,255,255,.10);
}

.hm-mobile-menu li a:hover {
  background: rgba(255,255,255,.10);
}
```

---

# ✅ 13) JS: Sticky header + offcanvas open/close + Woo cart count refresh

Create:

✅ `assets/js/header-footer.js`

```javascript
(function () {
  "use strict";

  function qs(sel, root) {
    return (root || document).querySelector(sel);
  }
  function qsa(sel, root) {
    return Array.from((root || document).querySelectorAll(sel));
  }

  // Sticky Header
  function initStickyHeader() {
    const header = qs(".hm-header");
    if (!header) return;

    const stickyPoint = 60;

    window.addEventListener("scroll", function () {
      if (window.scrollY > stickyPoint) header.classList.add("is-sticky");
      else header.classList.remove("is-sticky");
    });
  }

  // Offcanvas Menu
  function initOffcanvasMenu() {
    const offcanvas = qs("#hmOffcanvas");
    if (!offcanvas) return;

    const openButtons = qsa(".hm-burger, .hm-categories-btn"); // reuse categories btn to open menu
    const closeButtons = qsa("[data-hm-close]", offcanvas);

    function open() {
      offcanvas.classList.add("is-open");
      offcanvas.setAttribute("aria-hidden", "false");
      document.documentElement.classList.add("hm-lock");
    }

    function close() {
      offcanvas.classList.remove("is-open");
      offcanvas.setAttribute("aria-hidden", "true");
      document.documentElement.classList.remove("hm-lock");
    }

    openButtons.forEach((btn) => btn.addEventListener("click", open));
    closeButtons.forEach((btn) => btn.addEventListener("click", close));

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") close();
    });
  }

  // WooCommerce cart count refresh (AJAX add_to_cart)
  function initWooCartCount() {
    const cartCount = qs(".hm-cart-count");
    if (!cartCount) return;

    document.body?.addEventListener?.("added_to_cart", function () {
      // Woo triggers fragments refresh, we just wait a bit then re-check
      setTimeout(function () {
        const refreshed = qs(".hm-cart-count");
        if (refreshed && refreshed.textContent) {
          cartCount.textContent = refreshed.textContent;
        }
      }, 600);
    });
  }

  // init
  document.addEventListener("DOMContentLoaded", function () {
    initStickyHeader();
    initOffcanvasMenu();
    initWooCartCount();
  });
})();
```

Add lock style in `assets/css/header-footer.css` bottom:

```css
.hm-lock {
  overflow: hidden;
}
```

Enqueue in `inc/enqueue.php`:

```php
wp_enqueue_script(
    'himalayanmart-header-footer',
    get_template_directory_uri() . '/assets/js/header-footer.js',
    array(),
    '1.0.0',
    true
);
```

---

# ✅ 14) Customizer: Add header options (phone/email) + transparent header toggle

Now we add options that appear only for Header Layout 2/4.

✅ Update Customizer: `inc/customizer/header-footer.php`

Add these settings:

```php
// Phone
$wp_customize->add_setting('himalayanmart_phone', array(
    'default'           => '+91 98765 43210',
    'sanitize_callback' => 'sanitize_text_field',
));
$wp_customize->add_control('himalayanmart_phone', array(
    'type'    => 'text',
    'section' => 'himalayanmart_header_footer',
    'label'   => __('Header Phone', 'himalayanmart'),
));

// Email
$wp_customize->add_setting('himalayanmart_email', array(
    'default'           => 'support@example.com',
    'sanitize_callback' => 'sanitize_email',
));
$wp_customize->add_control('himalayanmart_email', array(
    'type'    => 'text',
    'section' => 'himalayanmart_header_footer',
    'label'   => __('Header Email', 'himalayanmart'),
));
```

---

# ✅ 15) OPTIONAL (Premium feel): Elementor Header/Footer Template Support

If you want same system like Astra Builder:

### Strategy:

* Add Customizer option:

  * Header Source: Theme Layout / Elementor Template
  * Footer Source: Theme Layout / Elementor Template

Then:

* If Elementor template selected, render template using Elementor’s frontend API.

If you want, I’ll implement this too (it’s next-level).

---

# ✅ Next continuation (if you say Continue)

I will add:

✅ **Header Layout 3 Categories dropdown menu (Woo categories mega style)**
✅ **Search bar with product suggestion AJAX** (Woo)
✅ **Header “Homestays” quick search mini form**
✅ **Footer payment icons + social links from Customizer**

Just say: **continue**
