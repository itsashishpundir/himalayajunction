<?php
/**
 * Enqueue scripts and styles
 */
function himalayanmart_scripts() {
	wp_enqueue_style( 'himalayanmart-style', get_stylesheet_uri(), array(), HIMALAYANMART_VERSION );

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

	wp_enqueue_script(
		'himalayanmart-header-footer',
		get_template_directory_uri() . '/assets/js/header-footer.js',
		array(),
		'1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'himalayanmart_scripts' );

/**
 * Enqueue Customizer scripts and styles
 */
function himalayanmart_customize_controls_enqueue() {
	wp_enqueue_style(
		'himalayanmart-customizer-controls',
		get_template_directory_uri() . '/assets/css/customizer-controls.css',
		array(),
		'1.0.0'
	);
}
add_action( 'customize_controls_enqueue_scripts', 'himalayanmart_customize_controls_enqueue' );
