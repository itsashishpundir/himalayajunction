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
<?php get_template_part('template-parts/header/parts/offcanvas-menu'); ?>
