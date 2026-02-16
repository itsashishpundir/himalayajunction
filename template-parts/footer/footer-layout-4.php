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
