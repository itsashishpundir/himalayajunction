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
<?php get_template_part('template-parts/header/parts/offcanvas-menu'); ?>
