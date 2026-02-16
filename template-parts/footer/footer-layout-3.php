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
