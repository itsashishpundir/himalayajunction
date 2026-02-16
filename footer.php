<?php
/**
 * The template for displaying the footer
 *
 * @package HimalayanMart
 */
?>

	</div><!-- #content -->

	<?php
	// Get selected footer layout from customizer
	$layout = get_theme_mod('himalayanmart_footer_layout', 'layout-1');

	// Page-specific override
	if (is_singular()) {
		$override = get_post_meta(get_the_ID(), '_hm_footer_layout_override', true);
		if (!empty($override)) {
			$layout = $override;
		}
	}

	// Load the appropriate footer layout template
	get_template_part('template-parts/footer/footer', $layout);
	?>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
