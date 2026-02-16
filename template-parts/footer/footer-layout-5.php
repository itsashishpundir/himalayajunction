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
