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
<?php get_template_part('template-parts/header/parts/offcanvas-menu'); ?>
