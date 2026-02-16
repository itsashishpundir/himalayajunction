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
