<?php
/**
 * Theme Setup
 */

if ( ! function_exists( 'himalayanmart_setup' ) ) :
	function himalayanmart_setup() {
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'woocommerce' );
		add_theme_support( 'customize-selective-refresh-widgets' );
		add_theme_support( 'custom-logo' );

		register_nav_menus( array(
			'primary' => esc_html__( 'Primary Menu', 'himalayanmart' ),
			'footer'  => esc_html__( 'Footer Menu', 'himalayanmart' ),
		) );
	}
endif;
add_action( 'after_setup_theme', 'himalayanmart_setup' );

/**
 * Register Footer Sidebars (widgets)
 */
function himalayanmart_register_sidebars() {

	$footers = array(
		'footer-1' => __('Footer Column 1', 'himalayanmart'),
		'footer-2' => __('Footer Column 2', 'himalayanmart'),
		'footer-3' => __('Footer Column 3', 'himalayanmart'),
		'footer-4' => __('Footer Column 4', 'himalayanmart'),
	);

	foreach ($footers as $id => $name) {
		register_sidebar(array(
			'name'          => $name,
			'id'            => $id,
			'before_widget' => '<div class="hm-widget %2$s" id="%1$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="hm-widget-title">',
			'after_title'   => '</h3>',
		));
	}
}
add_action('widgets_init', 'himalayanmart_register_sidebars');
