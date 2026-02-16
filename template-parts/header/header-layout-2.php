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
<?php get_template_part('template-parts/header/parts/offcanvas-menu'); ?>
